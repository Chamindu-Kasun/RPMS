document.addEventListener('DOMContentLoaded', function() {
    // No setup needed on load
});

function loadPeriodForEdit(period) {
    const form = document.querySelector('#period-form form');
    const heading = document.querySelector('#period-form h2');
    
    heading.textContent = 'Edit research period: ' + period.name;
    
    form.querySelector('[name="action"]').value = 'edit';
    form.querySelector('[name="period_id"]').value = period.period_id;
    form.querySelector('[name="name"]').value = period.name;
    form.querySelector('[name="start_date"]').value = period.start_date;
    form.querySelector('[name="end_date"]').value = period.end_date;
    form.querySelector('[name="is_active"]').checked = (period.is_active == 1);
    
    form.querySelector('button[type="submit"]').textContent = 'Update research period';
    
    document.querySelector('#period-form').scrollIntoView({ behavior: 'smooth' });
}