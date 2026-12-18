<!-- Change Passkey Modal -->
<div class="modal fade" id="changePasskeyModal">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="changePasskeyLabel"> Change Your Passkey </h5>
      </div>
      <div class="modal-body">
        <form id="changePasskeyForm">
          <div class="mb-3">
            <label for="new_passkey" class="form-label"> New Passkey </label>
            <input type="password" class="form-control" id="new_passkey" name="new_passkey" required>
          </div>
          <div class="mb-4">
            <label for="confirm_passkey" class="form-label"> Confirm Passkey </label>
            <input type="password" class="form-control" id="confirm_passkey" name="confirm_passkey" required>
          </div>
          <button type="submit" class="btn btn-primary w-100"> Welcome to MUSIKArch </button>
          <button type="button" class="btn btn-outline-secondary w-100 mt-2" data-bs-dismiss="modal">Cancel</button>
        </form>
      </div>
    </div>
  </div>
</div>