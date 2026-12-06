@php
$alerttype = session('alerttype') ?? request('alerttype');
$alertmessage = session('alertmessage') ?? request('alertmessage') ?? 'Your operation was successful!';
@endphp

@if(!empty($alerttype) && in_array($alerttype, [1, 2, 3]))
@php
// Alert Type 1: Light Grey / White background
$bgColor = '#f8f9fa';
$textColor = '#212529';
$subtextColor = '#6c757d';

// Alert Type 2: Soft Pink background
if ($alerttype == 2) {
$bgColor = '#ffc0cb';
$textColor = '#212529';
$subtextColor = '#495057';
}
// Alert Type 3: Soft Light Blue background
else if ($alerttype == 3) {
$bgColor = '#87ceeb';
$textColor = '#212529';
$subtextColor = '#495057';
}
@endphp

<div class="modal fade show d-block"
    id="customAlertModal"
    tabindex="-1"
    role="dialog"
    aria-labelledby="customAlertModalLabel"
    aria-hidden="false"
    style="background-color: rgba(0, 0, 0, 0.45); z-index: 1050;">

    <div class="modal-dialog modal-dialog-centered"
        role="document"
        style="max-width: 340px; margin: 1.75rem auto;">

        <div class="modal-content text-center p-4 border-0"
            style="background-color: {{ $bgColor }}; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.2);">

            <div class="modal-body p-0">

                <!-- Green Checkmark Circle -->
                <div class="d-flex align-items-center justify-content-center mx-auto mb-3"
                    style="width: 72px; height: 72px; background-color: #20c997; border-radius: 50%;">

                    <i class="bi bi-check-lg"
                        style="font-size: 2.8rem; color: #ffffff; -webkit-text-stroke: 1px #ffffff;">
                    </i>

                </div>

                <!-- Title -->
                <h4 class="fw-bold mb-2"
                    style="color: {{ $textColor }}; font-size: 1.3rem;">
                    Success
                </h4>

                <!-- Message -->
                <p class="mb-4 px-2"
                    style="color: {{ $subtextColor }}; font-size: 0.95rem; line-height: 1.4;">
                    {{ $alertmessage }}
                </p>

                <!-- OK Button -->
                <button type="button"
                    id="customAlertOkButton"
                    class="btn w-100 py-2 fw-bold"
                    onclick="closeCustomAlertModal()"
                    style="background-color: #20c997; color: #ffffff; border-radius: 12px; border: none; font-size: 1rem; letter-spacing: 0.5px;">
                    OK
                </button>

            </div>
        </div>
    </div>
</div>

<script>
function closeCustomAlertModal() {
    const modal = document.getElementById('customAlertModal');
    const button = document.getElementById('customAlertOkButton');

    if (!modal) {
        return;
    }

    // Remove focus from the button first
    if (button) {
        button.blur();
    }

    // Hide the popup
    modal.classList.remove('show');
    modal.classList.remove('d-block');
    modal.style.display = 'none';

    // Accessibility
    modal.setAttribute('aria-hidden', 'true');
}
</script>
@endif