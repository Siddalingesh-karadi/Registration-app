// Wait until the HTML document is ready before attaching event listeners
document.addEventListener('DOMContentLoaded', function () {
  // ---- Plain JavaScript: live character counter for the Address field ----
  const address = document.getElementById('address');
  const count = document.getElementById('count');
  const maxChars = 200;

  function updateCounter() {
    const length = address.value.length;
    count.textContent = length + ' / ' + maxChars;
    // Highlight the counter in red when close to or at the limit
    count.classList.toggle('limit', length >= 180);
  }

  address.addEventListener('input', updateCounter);
  // Run once on load in case the browser restored previous text
  updateCounter();
});

// ---- jQuery: client-side form validation before submitting to PHP ----
$(function () {
  // Helper to check that a YYYY-MM-DD string is a real calendar date strictly in the past
  function isPastDate(dateText) {
    if (!/^\d{4}-\d{2}-\d{2}$/.test(dateText)) {
      return false;
    }

    const parts = dateText.split('-').map(Number);
    const entered = new Date(parts[0], parts[1] - 1, parts[2]);

    // Reject impossible dates like 2024-02-31 (which JS rolls over to March)
    if (
      entered.getFullYear() !== parts[0] ||
      entered.getMonth() !== parts[1] - 1 ||
      entered.getDate() !== parts[2]
    ) {
      return false;
    }

    // Compare against today at local midnight so today's date is rejected
    const now = new Date();
    const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
    return entered < today;
  }

  $('#regForm').on('submit', function (e) {
    const form = $(this);
    let isValid = true;
    let firstInvalid = null;

    // Remove error messages and red borders from the previous attempt
    form.find('.error').remove();
    form.find('.invalid').removeClass('invalid');

    // Helper to mark a field invalid and display a message right underneath it
    function check(name, condition, message) {
      if (condition) {
        return;
      }

      const field = form.find('[name="' + name + '"]').first();
      const fieldset = field.closest('fieldset');
      const target = fieldset.length ? fieldset : field;
      const container = fieldset.length ? fieldset : field.closest('.field');

      target.addClass('invalid');
      $('<span class="error">').text(message).appendTo(container);

      if (!firstInvalid) {
        firstInvalid = target;
      }
      isValid = false;
    }

    // Helper to read and trim a field's value
    function val(name) {
      return $.trim(form.find('[name="' + name + '"]').val());
    }

    const fullName = val('name');
    const email = val('email');
    const phone = val('phone');
    const dob = val('dob');
    const course = val('course');
    const addressText = val('address');

    // Validate each field
    check(
      'name',
      /^(?=.*\p{L})[\p{L} .'-]{2,60}$/u.test(fullName),
      'Enter your full name (2–60 characters, letters only).'
    );
    check(
      'email',
      /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email),
      'Enter a valid email address.'
    );
    check(
      'phone',
      /^[6-9]\d{9}$/.test(phone),
      'Enter a 10-digit mobile number starting with 6–9.'
    );
    check(
      'dob',
      isPastDate(dob),
      'Choose a valid date of birth in the past.'
    );
    check(
      'course',
      course !== '',
      'Choose a course from the list.'
    );
    check(
      'gender',
      form.find('[name="gender"]:checked').length > 0,
      'Select a gender.'
    );
    check(
      'skills[]',
      form.find('[name="skills[]"]:checked').length > 0,
      'Select at least one skill.'
    );
    check(
      'address',
      addressText.length > 0 && addressText.length <= 200,
      'Enter your address (maximum 200 characters).'
    );

    // Stop the form from submitting if any rule failed
    if (!isValid) {
      e.preventDefault();
      if (firstInvalid) {
        firstInvalid[0].scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    }
  });
});
