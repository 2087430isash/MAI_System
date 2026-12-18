<?php
session_start();
if (!isset($_SESSION['user_id']) || !in_array($_SESSION['position'] ?? '', ['Administrator', 'Moderator', 'Conductor'], true)) {
    $_SESSION['login_required'] = true;
    header('Location:/MAI_System/legacy/maisys/index.php');
    exit;
}
require_once '../../../config/db_con.php';

function slotRangeLabel(array $rule): string
{
    $start = sprintf('%02d', (int)$rule['start_no']);
    $end = $rule['end_no'] === null ? 'and above' : sprintf('%02d', (int)$rule['end_no']);
    return $start . ($rule['end_no'] === null ? '+' : '–' . $end);
}

function countUnmatchedUserSlots(mysqli $conn): int
{
    $result = $conn->query(
        "SELECT COUNT(*)
         FROM tbl_users u
         LEFT JOIN tbl_copy_slot_rules r
           ON u.copy_slot_no >= r.start_no AND (r.end_no IS NULL OR u.copy_slot_no <= r.end_no)
         WHERE u.position IN ('Member', 'Custodian')
           AND u.copy_slot_no IS NOT NULL
           AND r.rule_id IS NULL"
    );
    return (int)$result->fetch_row()[0];
}

function syncRoleCopySlots(mysqli $conn): bool
{
    $missingRules = $conn->query(
        "SELECT COUNT(*)
         FROM tbl_users u
         WHERE u.position IN ('Moderator', 'Conductor')
           AND NOT EXISTS (
               SELECT 1
               FROM tbl_copy_slot_rules r
               WHERE r.role_name = u.position
           )"
    );
    if ((int)$missingRules->fetch_row()[0] > 0) {
        return false;
    }

    $conn->query(
        "UPDATE tbl_users u
         JOIN (
             SELECT role_name, MIN(start_no) AS start_no
             FROM tbl_copy_slot_rules
             WHERE role_name IN ('Moderator', 'Conductor')
             GROUP BY role_name
         ) r ON r.role_name = u.position
         SET u.copy_slot_no = r.start_no
         WHERE u.position IN ('Moderator', 'Conductor')
           AND (u.copy_slot_no IS NULL OR u.copy_slot_no <> r.start_no)"
    );
    return true;
}

$message = '';
$notificationType = 'success';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $message = 'Could not save copy slot settings.';

    try {
        $conn->begin_transaction();

        if ($action === 'save_rule') {
            $ruleId = (int)($_POST['rule_id'] ?? 0);
            $startRaw = trim($_POST['start_no'] ?? '');
            $endRaw = trim($_POST['end_no'] ?? '');
            $roleName = trim($_POST['role_name'] ?? '');
            $startNo = ctype_digit($startRaw) ? (int)$startRaw : false;
            $endNo = $endRaw === '' ? null : (ctype_digit($endRaw) ? (int)$endRaw : false);

            if ($startNo === false || $startNo < 1 || $startNo > 2147483647 || ($endRaw !== '' && ($endNo === false || $endNo < $startNo || $endNo > 2147483647)) || $roleName === '' || strlen($roleName) > 80) {
                $message = 'Enter a valid start number, an optional end number no smaller than the start, and a role name of up to 80 characters.';
                $notificationType = 'error';
                $conn->rollback();
            } else {
                $rulesResult = $conn->query('SELECT rule_id,start_no,end_no FROM tbl_copy_slot_rules FOR UPDATE');
                $overlap = false;
                $ruleExists = $ruleId === 0;
                $newEnd = $endNo === null ? PHP_INT_MAX : (int)$endNo;
                while ($existing = $rulesResult->fetch_assoc()) {
                    if ((int)$existing['rule_id'] === $ruleId) {
                        $ruleExists = true;
                        continue;
                    }
                    $existingStart = (int)$existing['start_no'];
                    $existingEnd = $existing['end_no'] === null ? PHP_INT_MAX : (int)$existing['end_no'];
                    if ((int)$startNo <= $existingEnd && $existingStart <= $newEnd) {
                        $overlap = true;
                        break;
                    }
                }

                if (!$ruleExists) {
                    $message = 'The selected copy slot no longer exists. Reload the page and try again.';
                    $notificationType = 'error';
                    $conn->rollback();
                } elseif ($overlap) {
                    $message = 'That copy-number range overlaps an existing slot. Adjust the range and try again.';
                    $notificationType = 'error';
                    $conn->rollback();
                } else {
                    if ($ruleId > 0) {
                        $statement = $conn->prepare('UPDATE tbl_copy_slot_rules SET start_no=?,end_no=?,role_name=? WHERE rule_id=?');
                        $statement->bind_param('iisi', $startNo, $endNo, $roleName, $ruleId);
                    } else {
                        $statement = $conn->prepare('INSERT INTO tbl_copy_slot_rules(start_no,end_no,role_name) VALUES(?,?,?)');
                        $statement->bind_param('iis', $startNo, $endNo, $roleName);
                    }
                    $statement->execute();
                    if (!syncRoleCopySlots($conn)) {
                        $conn->rollback();
                        $message = 'These changes would leave an existing Moderator or Conductor without a matching role entry. Keep a matching Copy Slot Settings entry for each role.';
                        $notificationType = 'error';
                    } elseif (countUnmatchedUserSlots($conn) > 0) {
                        $conn->rollback();
                        $message = 'These changes would leave an assigned Member or Custodian copy number outside all configured voice ranges. Reassign the user first.';
                        $notificationType = 'error';
                    } else {
                        $conn->query(
                            "UPDATE tbl_copies c
                             LEFT JOIN tbl_copy_slot_rules r
                               ON c.copy_no >= r.start_no AND (r.end_no IS NULL OR c.copy_no <= r.end_no)
                             SET c.voice_part=COALESCE(r.role_name,'Others')"
                        );
                        $conn->commit();
                        $message = 'Copy slot settings saved.';
                    }
                }
            }
        } elseif ($action === 'delete_rules') {
            $selectedIds = $_POST['selected'] ?? [];
            $ruleIds = array_values(array_unique(array_filter(array_map('intval', is_array($selectedIds) ? $selectedIds : []), function ($id) {
                return $id > 0;
            })));
            if (!$ruleIds) {
                $message = 'Select at least one copy slot to delete.';
                $notificationType = 'error';
                $conn->rollback();
            } else {
                $placeholders = implode(',', array_fill(0, count($ruleIds), '?'));
                $statement = $conn->prepare("DELETE FROM tbl_copy_slot_rules WHERE rule_id IN ($placeholders)");
                $types = str_repeat('i', count($ruleIds));
                $statement->bind_param($types, ...$ruleIds);
                $statement->execute();
                if ($statement->affected_rows !== count($ruleIds)) {
                    $message = 'One or more selected copy slots no longer exist. No changes were applied.';
                    $notificationType = 'error';
                    $conn->rollback();
                } else {
                    if (!syncRoleCopySlots($conn)) {
                        $conn->rollback();
                        $message = 'The selected slot is configured for an existing Moderator or Conductor. Keep a matching Copy Slot Settings entry for each role.';
                        $notificationType = 'error';
                    } elseif (countUnmatchedUserSlots($conn) > 0) {
                        $conn->rollback();
                        $message = 'The selected slot is assigned to a Member or Custodian. Reassign those users before deleting it.';
                        $notificationType = 'error';
                    } else {
                        $conn->query(
                            "UPDATE tbl_copies c
                             LEFT JOIN tbl_copy_slot_rules r
                               ON c.copy_no >= r.start_no AND (r.end_no IS NULL OR c.copy_no <= r.end_no)
                             SET c.voice_part=COALESCE(r.role_name,'Others')"
                        );
                        $conn->commit();
                        $deletedCount = count($ruleIds);
                        $message = $deletedCount . ($deletedCount === 1 ? ' copy slot deleted.' : ' copy slots deleted.') . ' Existing copies now use the remaining settings.';
                    }
                }
            }
        } else {
            $message = 'Unknown copy slot action.';
            $notificationType = 'error';
            $conn->rollback();
        }
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        error_log('Copy slot settings failed: ' . $e->getMessage());
        $message = 'Could not save copy slot settings because of a database error. No changes were applied.';
        $notificationType = 'error';
    }

    $_SESSION['copy_slot_notification'] = ['message' => $message, 'type' => $notificationType];
    header('Location: general_settings.php');
    exit;
}

$notification = $_SESSION['copy_slot_notification'] ?? null;
unset($_SESSION['copy_slot_notification']);
$rules = $conn->query('SELECT rule_id,start_no,end_no,role_name FROM tbl_copy_slot_rules ORDER BY start_no');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Settings | MUSIKArch</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="/MAI_System/legacy/assets/stylesheets/sidebar.css">
</head>
<body>
<?php include '../../sidebar.php'; ?>
<main class="main-content"><div class="container-fluid">
  <div class="page-head"><div><h1>Settings</h1><p>Configure system-wide archive behavior.</p></div></div>
  <h2 class="h5 mb-3">Copy Slot Settings</h2>
  <div class="card-panel content-pad">
    <form method="post" id="slotRuleTableForm">
      <input type="hidden" name="action" value="delete_rules">
      <div class="crud-toolbar">
        <span class="selection-count">0 selected</span>
        <button type="button" class="icon-action" data-tooltip="Add Range" data-bs-toggle="modal" data-bs-target="#slotRuleModal"><i class="fas fa-plus"></i></button>
        <button type="button" class="icon-action" id="editSlotRule" data-tooltip="Edit Selected" disabled><i class="fas fa-pen"></i></button>
        <button type="button" class="icon-action catalog-delete danger" id="deleteSlotRules" data-tooltip="Delete Selected" disabled><i class="fas fa-trash"></i></button>
      </div>
      <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th style="width:44px"><input type="checkbox" class="select-all"></th><th>Copy No. Range</th><th>Assigned Role</th></tr></thead>
        <tbody>
        <?php $hasRules = false; while ($rule = $rules->fetch_assoc()): $hasRules = true; ?>
          <tr data-id="<?= (int)$rule['rule_id'] ?>" data-start="<?= (int)$rule['start_no'] ?>" data-end="<?= $rule['end_no'] === null ? '' : (int)$rule['end_no'] ?>" data-role="<?= htmlspecialchars($rule['role_name'], ENT_QUOTES) ?>">
            <td><input type="checkbox" class="row-check" name="selected[]" value="<?= (int)$rule['rule_id'] ?>"></td>
            <td><?= htmlspecialchars(slotRangeLabel($rule)) ?></td>
            <td><?= htmlspecialchars($rule['role_name']) ?></td>
          </tr>
        <?php endwhile; if (!$hasRules): ?>
          <tr><td colspan="3" class="text-center text-muted py-4">No copy slot ranges configured. Unmatched copies are assigned “Others”.</td></tr>
        <?php endif; ?>
        </tbody>
      </table></div>
    </form>
  </div>
</div></main>

<div class="modal fade" id="slotRuleModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog"><form method="post" class="modal-content" id="slotRuleForm">
    <div class="modal-header"><h5 class="modal-title" id="slotRuleTitle">Add Copy Slot Range</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">
      <input type="hidden" name="action" value="save_rule">
      <input type="hidden" name="rule_id" value="0">
      <div class="row g-2">
        <div class="col-6"><label class="form-label" for="slotStart">Starts at</label><input id="slotStart" name="start_no" type="number" min="1" max="2147483647" class="form-control" required><div class="form-text">First copy number assigned.</div></div>
        <div class="col-6"><label class="form-label" for="slotEnd">Ends at</label><input id="slotEnd" name="end_no" type="number" min="1" max="2147483647" class="form-control"><div class="form-text">Leave blank for no upper limit.</div></div>
      </div>
      <label class="form-label mt-3" for="slotRole">Role name</label><input id="slotRole" name="role_name" maxlength="80" class="form-control" placeholder="e.g. Tenor or Assistant Conductor" required>
    </div>
    <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button class="btn btn-gold">Save Range</button></div>
  </form></div>
</div>
<div class="modal fade" id="deleteSlotRulesModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Delete Copy Slots</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body">Delete the selected copy-number ranges? Existing copies will be reassigned using the remaining settings.</div>
    <div class="modal-footer"><button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-danger" id="confirmDeleteSlotRules">Delete</button></div>
  </div></div>
</div>
<script src="/MAI_System/legacy/maisys/sidebar.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="/MAI_System/legacy/maisys/toast.js?v=1"></script>
<script>
<?php if ($notification): ?>
showMaiToast(<?= json_encode($notification['message'], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>, <?= json_encode($notification['type']) ?>);
<?php endif; ?>
const slotModal = document.querySelector('#slotRuleModal');
const slotForm = document.querySelector('#slotRuleForm');
document.querySelector('#slotRuleTableForm [data-bs-target="#slotRuleModal"]').addEventListener('click', () => {
  slotForm.reset();
  slotForm.elements.rule_id.value = '0';
  document.querySelector('#slotRuleTitle').textContent = 'Add Copy Slot Range';
});
const slotTableForm = document.querySelector('#slotRuleTableForm');
const slotChecks = [...slotTableForm.querySelectorAll('.row-check')];
const selectAllSlots = slotTableForm.querySelector('.select-all');
const slotSelectionCount = slotTableForm.querySelector('.selection-count');
const editSlotButton = document.querySelector('#editSlotRule');
const deleteSlotsButton = document.querySelector('#deleteSlotRules');
function refreshSlotSelection() {
  const selected = slotChecks.filter(checkbox => checkbox.checked);
  slotSelectionCount.textContent = `${selected.length} selected`;
  editSlotButton.disabled = selected.length !== 1;
  deleteSlotsButton.disabled = selected.length === 0;
  selectAllSlots.checked = slotChecks.length > 0 && selected.length === slotChecks.length;
}
selectAllSlots.addEventListener('change', () => {
  slotChecks.forEach(checkbox => { checkbox.checked = selectAllSlots.checked; });
  refreshSlotSelection();
});
slotChecks.forEach(checkbox => checkbox.addEventListener('change', refreshSlotSelection));
editSlotButton.addEventListener('click', () => {
  const selected = slotChecks.find(checkbox => checkbox.checked);
  const row = selected?.closest('tr');
  if (!row) return;
  slotForm.elements.rule_id.value = row.dataset.id;
  slotForm.elements.start_no.value = row.dataset.start;
  slotForm.elements.end_no.value = row.dataset.end;
  slotForm.elements.role_name.value = row.dataset.role;
  document.querySelector('#slotRuleTitle').textContent = 'Edit Copy Slot Range';
  bootstrap.Modal.getOrCreateInstance(slotModal).show();
});
deleteSlotsButton.addEventListener('click', () => bootstrap.Modal.getOrCreateInstance(document.querySelector('#deleteSlotRulesModal')).show());
document.querySelector('#confirmDeleteSlotRules').addEventListener('click', () => slotTableForm.submit());
</script>
</body>
</html>
