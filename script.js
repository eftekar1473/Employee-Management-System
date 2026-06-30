const form = document.getElementById("employeeForm");

const empName = document.getElementById("emp_name");
const empId = document.getElementById("emp_id");
const department = document.getElementById("department");
const salary = document.getElementById("salary");
const joinDate = document.getElementById("join_date");
const phone = document.getElementById("phone");

// Error Elements
const nameError = document.getElementById("nameError");
const idError = document.getElementById("idError");
const departmentError = document.getElementById("departmentError");
const salaryError = document.getElementById("salaryError");
const dateError = document.getElementById("dateError");
const phoneError = document.getElementById("phoneError");

// ----------------------------
// Employee Name Validation
// ----------------------------
function validateName() {

    let name = empName.value.trim();

    if (name === "") {
        nameError.innerHTML = "Employee name is required";
        return false;
    }

    if (name.length < 4) {
        nameError.innerHTML = "Minimum 4 characters required";
        return false;
    }

    nameError.innerHTML = "";
    return true;
}

// ----------------------------
// Employee ID Validation
// Format: EMP-1234
// ----------------------------
function validateEmpId() {

    let pattern = /^EMP-\d{4}$/;

    if (empId.value.trim() === "") {
        idError.innerHTML = "Employee ID is required";
        return false;
    }

    if (!pattern.test(empId.value.trim())) {
        idError.innerHTML = "Format should be EMP-1234";
        return false;
    }

    idError.innerHTML = "";
    return true;
}

// ----------------------------
// Department Validation
// ----------------------------
function validateDepartment() {

    if (department.value === "") {
        departmentError.innerHTML = "Please select a department";
        return false;
    }

    departmentError.innerHTML = "";
    return true;
}

// ----------------------------
// Salary Validation
// ----------------------------
function validateSalary() {

    let amount = Number(salary.value);

    if (salary.value === "") {
        salaryError.innerHTML = "Salary is required";
        return false;
    }

    if (amount <= 5000) {
        salaryError.innerHTML = "Salary must be greater than 5000";
        return false;
    }

    salaryError.innerHTML = "";
    return true;
}

// ----------------------------
// Join Date Validation
// ----------------------------
function validateDate() {

    if (joinDate.value === "") {
        dateError.innerHTML = "Join date is required";
        return false;
    }

    let today = new Date();
    let selected = new Date(joinDate.value);

    today.setHours(0, 0, 0, 0);

    if (selected > today) {
        dateError.innerHTML = "Future date is not allowed";
        return false;
    }

    dateError.innerHTML = "";
    return true;
}

// ----------------------------
// Phone Validation
// Exactly 11 digits
// ----------------------------
function validatePhone() {

    let pattern = /^\d{11}$/;

    if (phone.value.trim() === "") {
        phoneError.innerHTML = "Phone number is required";
        return false;
    }

    if (!pattern.test(phone.value.trim())) {
        phoneError.innerHTML = "Phone number must be exactly 11 digits";
        return false;
    }

    phoneError.innerHTML = "";
    return true;
}

// ----------------------------
// Real-Time Validation
// ----------------------------
empName.addEventListener("keyup", validateName);

empId.addEventListener("keyup", validateEmpId);

department.addEventListener("change", validateDepartment);

salary.addEventListener("keyup", validateSalary);

joinDate.addEventListener("change", validateDate);

phone.addEventListener("keyup", validatePhone);

// ----------------------------
// Submit Validation
// ----------------------------
form.addEventListener("submit", function (event) {

    let isValid = true;

    if (!validateName()) {
        isValid = false;
    }

    if (!validateEmpId()) {
        isValid = false;
    }

    if (!validateDepartment()) {
        isValid = false;
    }

    if (!validateSalary()) {
        isValid = false;
    }

    if (!validateDate()) {
        isValid = false;
    }

    if (!validatePhone()) {
        isValid = false;
    }

    if (!isValid) {
        event.preventDefault();
    }

});