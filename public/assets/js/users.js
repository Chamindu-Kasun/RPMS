// public/assets/js/users.js

document.addEventListener('DOMContentLoaded', function() {
    const form = document.querySelector('#user-form form');
    if (!form) return;

    // Ensure an 'action' hidden field exists (default: create)
    let actionField = form.querySelector('[name="action"]');
    if (!actionField) {
        actionField = document.createElement('input');
        actionField.type = 'hidden';
        actionField.name = 'action';
        actionField.value = 'create';
        form.appendChild(actionField);
    }

    // Reset to "create" mode when the Cancel link is clicked
    const cancelLink = form.querySelector('a.btn--secondary');
    if (cancelLink) {
        cancelLink.addEventListener('click', function() {
            resetFormToCreate();
        });
    }
});

/**
 * Populate the form with data for editing a specific user.
 * Called from the "Edit" button in each row: onclick="loadEditForm(...)"
 */
function loadEditForm(user) {
    const form = document.querySelector('#user-form form');
    const heading = document.querySelector('#user-form h2');
    
    heading.textContent = 'Edit user: ' + user.full_name;

    form.querySelector('[name="action"]').value = 'edit';
    form.querySelector('[name="user_id"]').value = user.user_id;
    form.querySelector('[name="full_name"]').value = user.full_name;
    form.querySelector('[name="email"]').value = user.email;
    form.querySelector('[name="role"]').value = user.role;
    form.querySelector('[name="registration_no"]').value = user.registration_no;
    form.querySelector('[name="department"]').value = user.department;
    form.querySelector('[name="is_eligible"]').checked = (user.is_eligible == 1);
    form.querySelector('[name="is_active"]').checked = (user.is_active == 1);

    const pwField = form.querySelector('[name="temporary_password"]');
    pwField.value = '';
    pwField.required = false;
    pwField.placeholder = 'Leave blank to keep current password';

    form.querySelector('button[type="submit"]').textContent = 'Update user';

    document.querySelector('#user-form').scrollIntoView({ behavior: 'smooth' });
}

/**
 * Reset the form back to "create" mode.
 */
function resetFormToCreate() {
    const form = document.querySelector('#user-form form');
    const heading = document.querySelector('#user-form h2');

    heading.textContent = 'Add a user';
    form.querySelector('[name="action"]').value = 'create';
    form.querySelector('[name="user_id"]').value = '';
    
    const pwField = form.querySelector('[name="temporary_password"]');
    pwField.required = true;
    pwField.placeholder = '';
}