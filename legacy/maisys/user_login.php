<!-- Login Modal -->
<div class="modal fade" id="loginModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content login-modal-content">

      <button type="button" class="btn-modal-close" data-bs-dismiss="modal" aria-label="Close">
        <i class="fas fa-times"></i>
      </button>

      <div class="row g-0 h-100">
        <!-- Visual Panel -->
        <div class="col-md-5 modal-visual">
          <div class="modal-visual-bg"></div>
          <div class="modal-visual-content">
            <div class="modal-brand-mark">
              <i class="fas fa-archive"></i>
            </div>
            <h2> MUSIKArch </h2>
            <p class="modal-tagline"> The official Music Archive system of Capitol University Glee Club </p>
          </div>

          <!-- System Updates -->
          <div class="modal-visual-updates">
            <h6> <i class="fas fa-bullhorn"></i> System Updates </h6>
            <ul>
              <li> Digital catalog launched </li>
              <li> Dispensing workflow integrated </li>
              <li> Audit trail logging enabled </li>
            </ul>
          </div>

          <div class="modal-visual-footer">
            <small> System Version 1.0.0 </small>
          </div>
        </div>

        <!-- Form Panel -->
        <div class="col-md-7 modal-form">
          <div class="form-head">
            <h3> Welcome Back </h3>
            <p> Sign in to manage your scores </p>
          </div>

          <form id="loginForm" method="post">
            <div class="form-floating-custom mb-3">
              <input type="text" class="form-control" id="user_id" name="user_id" placeholder="">
              <label for="user_id"> UID No. </label>
            </div>

            <div class="form-floating-custom mb-3 position-relative">
              <input type="password" class="form-control" id="passkey" name="passkey" placeholder="">
              <label for="passkey"> Passkey </label>
              <i class="fas fa-eye toggle-passkey" id="togglePasskey"></i>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="agreeTerms">
                <label class="form-check-label" for="agreeTerms">
                  I agree with <a href="#"> Terms and Policies </a>
                </label>
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">
              Proceed to Dashboard
              <span class="spinner-border spinner-border-sm d-none" id="loginSpinner"></span>
            </button>
            <div class="divider">
              <span> Or Contact </span>
            </div>

            <button type="button" class="btn btn-contact w-100">
              <i class="fas fa-headset"></i> System Service Admin
            </button>

            <a href="#" class="forgot-link">Forgot Passkey?</a>
          </form>
        </div>
      </div>

    </div>
  </div>
</div>

<?php include '../auth/passkey_modal.php'; ?>