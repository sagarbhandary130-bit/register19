// Native JavaScript: printing and character count.
document.addEventListener('DOMContentLoaded', () => {
    document.querySelector('#print')?.addEventListener('click', () => window.print());
    const reason = document.querySelector('[name="reason"]');
    const counter = document.querySelector('#counter');
    if (reason && counter) reason.addEventListener('input', () => {
        counter.textContent = `${reason.value.length} / 500`;
    });
    const form = document.querySelector('#application');
    if (form) form.addEventListener('reset', () => { if (counter) counter.textContent = '0 / 500'; });
});
// jQuery: live completion indicator and extra form validation.
if (window.jQuery) {
    jQuery(function ($) {
        const form = $('#application');
        if (!form.length) return;
        function updateProgress() {
            const fields = form.find(':input[required]');
            const valid = fields.filter(function () { return this.validity.valid && (this.type !== 'checkbox' || this.checked); }).length;
            const percent = Math.round(valid / fields.length * 100);
            $('#bar').css('width', percent + '%');
            $('#progressText').text(percent + '% completed');
        }
        form.on('input change', ':input', updateProgress);
        form.on('reset', () => setTimeout(updateProgress, 0));
        form.on('submit', function (event) {
            if ($.trim($('[name="name"]').val()).length === 0) {
                event.preventDefault();
                $('#message').text('Please enter your full name.');
                $('[name="name"]').trigger('focus');
            }
        });
        updateProgress();
    });
}
