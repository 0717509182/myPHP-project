/*function showForm(formid){
    document.querySelectorAll(".form-box").forEach(form => form.classList.remove("active"));
    document.getElementById(formid).classList.add("active");              
} */

    function showForm(formId) {
    // Remove active class from all form boxes
    document.querySelectorAll(".form-box").forEach(form => {
        form.classList.remove("active");
    });
    
    // Add active class to the selected form
    const targetForm = document.getElementById(formId);
    if (targetForm) {
        targetForm.classList.add("active");
    }
}

// Initialize the first form as active on page load
document.addEventListener('DOMContentLoaded', function() {
    // If no form is active, show the login form by default
    const activeForms = document.querySelectorAll('.form-box.active');
    if (activeForms.length === 0) {
        const loginForm = document.getElementById('login-form');
        if (loginForm) {
            loginForm.classList.add('active');
        }
    }
});