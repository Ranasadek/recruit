document.addEventListener("DOMContentLoaded", function () {
  console.log("user_modal.js loaded successfully! DOM ready.");

  // --- Helper function to update password rule UI (Shared) ---
  function updatePasswordRuleUI(element, isValid) {
    if (element) {
      element.classList.remove(isValid ? "invalid" : "valid");
      element.classList.add(isValid ? "valid" : "invalid");
    } else {
      // console.warn("Password rule UI element not found for update:", element); // Too noisy
    }
  }

  // --- Employer Registration Form: Elements & Logic ---
  const empRegForm = document.getElementById("empRegForm");
  const employerPasswordField = document.getElementById("employerPassword");
  const employerConfirmPasswordField = document.getElementById(
    "employerConfirmPassword"
  );
  const employerEmailField = document.getElementById("employerEmail");
  const employerCompanyNameField = document.getElementById("companyName"); // ID for Company Name input in Employer Reg Form
  const employerFullNameField = document.getElementById("employerFullName");
  const employerTitleField = document.getElementById("employerTitle");
  const employerAddressField = document.getElementById("employerAddress");

  // Employer Password rules UI elements
  const empPassLengthRule = document.getElementById("empPassLength");
  const empPassUpperRule = document.getElementById("empPassUpper");
  const empPassLowerRule = document.getElementById("empPassLower");
  const empPassNumberRule = document.getElementById("empPassNumber");
  const empPassSpecialRule = document.getElementById("empPassSpecial");

  // Employer Feedback UI elements
  const employerEmailFeedback = document.getElementById(
    "employerEmailFeedback"
  );
  const employerConfirmPasswordFeedback = document.getElementById(
    "employerConfirmPasswordFeedback"
  );

  function validateEmployerPassword() {
    if (!employerPasswordField) return false;
    const password = employerPasswordField.value;
    let allRulesMet = true;

    const lengthMet = password.length >= 8;
    updatePasswordRuleUI(empPassLengthRule, lengthMet);
    if (!lengthMet) allRulesMet = false;

    const upperMet = /[A-Z]/.test(password);
    updatePasswordRuleUI(empPassUpperRule, upperMet);
    if (!upperMet) allRulesMet = false;

    const lowerMet = /[a-z]/.test(password);
    updatePasswordRuleUI(empPassLowerRule, lowerMet);
    if (!lowerMet) allRulesMet = false;

    const numberMet = /[0-9]/.test(password);
    updatePasswordRuleUI(empPassNumberRule, numberMet);
    if (!numberMet) allRulesMet = false;

    const specialMet = /[@$!%*?&]/.test(password);
    updatePasswordRuleUI(empPassSpecialRule, specialMet);
    if (!specialMet) allRulesMet = false;

    return allRulesMet;
  }

  function validateEmployerConfirmPassword() {
    if (
      !employerPasswordField ||
      !employerConfirmPasswordField ||
      !employerConfirmPasswordFeedback
    )
      return false;
    const password = employerPasswordField.value;
    const confirmPassword = employerConfirmPasswordField.value;

    employerConfirmPasswordField.classList.remove("is-invalid", "is-valid");
    if (confirmPassword === "" && password === "") {
      // If both empty, don't show error yet
      employerConfirmPasswordFeedback.textContent = "";
      employerConfirmPasswordFeedback.style.display = "none";
      return true; // Consider it valid if main password is also empty initially
    }
    if (confirmPassword === "" && password !== "") {
      // If confirm is empty but main has value
      employerConfirmPasswordFeedback.textContent =
        "Please confirm your password.";
      employerConfirmPasswordFeedback.className =
        "validation-feedback invalid-feedback";
      employerConfirmPasswordFeedback.style.display = "block";
      employerConfirmPasswordField.classList.add("is-invalid");
      return false;
    }

    if (password === confirmPassword) {
      employerConfirmPasswordFeedback.textContent = "Passwords match!";
      employerConfirmPasswordFeedback.className =
        "validation-feedback valid-feedback";
      employerConfirmPasswordFeedback.style.display = "block";
      employerConfirmPasswordField.classList.add("is-valid");
      return true;
    } else {
      employerConfirmPasswordFeedback.textContent = "Passwords do not match.";
      employerConfirmPasswordFeedback.className =
        "validation-feedback invalid-feedback";
      employerConfirmPasswordFeedback.style.display = "block";
      employerConfirmPasswordField.classList.add("is-invalid");
      return false;
    }
  }

  function validateEmployerEmail() {
    if (
      !employerEmailField ||
      !employerCompanyNameField ||
      !employerEmailFeedback
    )
      return false;

    const email = employerEmailField.value.trim();
    const companyName = employerCompanyNameField.value
      .trim()
      .replace(/\s+/g, "")
      .toLowerCase();

    employerEmailField.classList.remove("is-invalid", "is-valid");
    employerEmailFeedback.style.display = "block";

    if (email === "") {
      employerEmailFeedback.textContent = "Email is required.";
      employerEmailFeedback.className = "validation-feedback invalid-feedback";
      employerEmailField.classList.add("is-invalid");
      return false;
    }

    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if (!emailRegex.test(email)) {
      employerEmailFeedback.textContent = "Invalid email format.";
      employerEmailFeedback.className = "validation-feedback invalid-feedback";
      employerEmailField.classList.add("is-invalid");
      return false;
    }

    if (companyName) {
      const emailParts = email.split("@");
      if (emailParts.length === 2) {
        const emailDomain = emailParts[1].toLowerCase();
        const expectedCompanyDomainPart = companyName; // e.g., "mycompany"

        // Allow emailDomain to be company.com or subdomain.company.com
        if (
          emailDomain.includes(expectedCompanyDomainPart) &&
          emailDomain.endsWith(".com")
        ) {
          // A more robust check might be needed if company names can have .com etc.
          employerEmailFeedback.textContent = "Email format looks good!";
          employerEmailFeedback.className =
            "validation-feedback valid-feedback";
          employerEmailField.classList.add("is-valid");
          return true;
        }
        employerEmailFeedback.textContent = `Email domain should typically relate to your company name (e.g., anything@${expectedCompanyDomainPart}.com).`;
        employerEmailFeedback.className =
          "validation-feedback invalid-feedback";
        employerEmailField.classList.add("is-invalid");
        return false;
      } else {
        // Malformed email
        employerEmailFeedback.textContent = "Invalid email format.";
        employerEmailFeedback.className =
          "validation-feedback invalid-feedback";
        employerEmailField.classList.add("is-invalid");
        return false;
      }
    } else {
      // Company name not yet entered
      employerEmailFeedback.textContent =
        "Valid email format. Domain will be checked against company name once entered.";
      employerEmailFeedback.className = "validation-feedback"; // Neutral or slightly positive
      // employerEmailField.classList.add('is-valid'); // Or wait for company name
      return true; // Format is okay, domain check pending
    }
  }

  if (employerPasswordField) {
    employerPasswordField.addEventListener("input", function () {
      validateEmployerPassword();
      validateEmployerConfirmPassword(); // Re-check confirm pass when main pass changes
    });
  }
  if (employerConfirmPasswordField) {
    employerConfirmPasswordField.addEventListener(
      "input",
      validateEmployerConfirmPassword
    );
  }
  if (employerEmailField) {
    employerEmailField.addEventListener("input", validateEmployerEmail);
  }
  if (employerCompanyNameField) {
    employerCompanyNameField.addEventListener("input", validateEmployerEmail); // Re-validate email if company name changes
  }

  window.finalValidateEmployerForm = function () {
    let allValid = true;
    if (!validateEmployerEmail()) allValid = false;
    if (!validateEmployerPassword()) allValid = false;
    if (!validateEmployerConfirmPassword()) allValid = false;

    if (employerFullNameField && employerFullNameField.value.trim() === "") {
      alert("Full Name is required.");
      employerFullNameField.focus();
      return false;
    }
    if (employerTitleField && employerTitleField.value.trim() === "") {
      alert("Your Title is required.");
      employerTitleField.focus();
      return false;
    }
    if (
      employerCompanyNameField &&
      employerCompanyNameField.value.trim() === ""
    ) {
      alert("Company Name is required.");
      employerCompanyNameField.focus();
      return false;
    }
    if (employerAddressField && employerAddressField.value.trim() === "") {
      alert("Company Address is required.");
      employerAddressField.focus();
      return false;
    }

    if (!allValid) {
      alert("Please correct the errors in the registration form.");
      return false;
    }
    return true;
  };

  window.clearEmployerForm = function () {
    if (empRegForm) empRegForm.reset();
    const fieldsToReset = [
      employerPasswordField,
      employerConfirmPasswordField,
      employerEmailField,
      employerCompanyNameField,
      employerFullNameField,
      employerTitleField,
      employerAddressField,
    ];
    fieldsToReset.forEach((field) => {
      if (field) field.classList.remove("is-invalid", "is-valid");
    });

    if (empPassLengthRule) updatePasswordRuleUI(empPassLengthRule, false);
    if (empPassUpperRule) updatePasswordRuleUI(empPassUpperRule, false);
    if (empPassLowerRule) updatePasswordRuleUI(empPassLowerRule, false);
    if (empPassNumberRule) updatePasswordRuleUI(empPassNumberRule, false);
    if (empPassSpecialRule) updatePasswordRuleUI(empPassSpecialRule, false);

    if (employerEmailFeedback) {
      employerEmailFeedback.textContent = "";
      employerEmailFeedback.style.display = "none";
    }
    if (employerConfirmPasswordFeedback) {
      employerConfirmPasswordFeedback.textContent = "";
      employerConfirmPasswordFeedback.style.display = "none";
    }
  };

  // --- Job Seeker Registration Form Elements & Logic ---
  const jsRegForm = document.getElementById("jsRegForm");
  const jsPasswordField = document.getElementById("jobseekerPassword");
  const jsConfirmPasswordField = document.getElementById(
    "jobseekerConfirmPassword"
  );
  const jsEmailField = document.getElementById("jobseekerEmail");
  const jsFullNameField = document.getElementById("jobseekerFullName");
  const jsTitleField = document.getElementById("jobseekerTitle");

  // Job Seeker Password rules UI elements
  const jsPassLengthRule = document.getElementById("jsPassLength");
  const jsPassUpperRule = document.getElementById("jsPassUpper");
  const jsPassLowerRule = document.getElementById("jsPassLower");
  const jsPassNumberRule = document.getElementById("jsPassNumber");
  const jsPassSpecialRule = document.getElementById("jsPassSpecial");

  // Job Seeker Feedback UI elements
  const jsEmailFeedback = document.getElementById("jobseekerEmailFeedback");
  const jsConfirmPasswordFeedback = document.getElementById(
    "jobseekerConfirmPasswordFeedback"
  );

  function validateJobseekerPassword() {
    if (!jsPasswordField) return false;
    const password = jsPasswordField.value;
    let allRulesMet = true;

    const lengthMet = password.length >= 8;
    updatePasswordRuleUI(jsPassLengthRule, lengthMet);
    if (!lengthMet) allRulesMet = false;

    const upperMet = /[A-Z]/.test(password);
    updatePasswordRuleUI(jsPassUpperRule, upperMet);
    if (!upperMet) allRulesMet = false;

    const lowerMet = /[a-z]/.test(password);
    updatePasswordRuleUI(jsPassLowerRule, lowerMet);
    if (!lowerMet) allRulesMet = false;

    const numberMet = /[0-9]/.test(password);
    updatePasswordRuleUI(jsPassNumberRule, numberMet);
    if (!numberMet) allRulesMet = false;

    const specialMet = /[@$!%*?&]/.test(password);
    updatePasswordRuleUI(jsPassSpecialRule, specialMet);
    if (!specialMet) allRulesMet = false;

    return allRulesMet;
  }

  function validateJobseekerConfirmPassword() {
    if (
      !jsPasswordField ||
      !jsConfirmPasswordField ||
      !jsConfirmPasswordFeedback
    )
      return false;
    const password = jsPasswordField.value;
    const confirmPassword = jsConfirmPasswordField.value;

    jsConfirmPasswordField.classList.remove("is-invalid", "is-valid");
    if (confirmPassword === "" && password === "") {
      jsConfirmPasswordFeedback.textContent = "";
      jsConfirmPasswordFeedback.style.display = "none";
      return true;
    }
    if (confirmPassword === "" && password !== "") {
      jsConfirmPasswordFeedback.textContent = "Please confirm your password.";
      jsConfirmPasswordFeedback.className =
        "validation-feedback invalid-feedback";
      jsConfirmPasswordFeedback.style.display = "block";
      jsConfirmPasswordField.classList.add("is-invalid");
      return false;
    }

    if (password === confirmPassword) {
      jsConfirmPasswordFeedback.textContent = "Passwords match!";
      jsConfirmPasswordFeedback.className =
        "validation-feedback valid-feedback";
      jsConfirmPasswordFeedback.style.display = "block";
      jsConfirmPasswordField.classList.add("is-valid");
      return true;
    } else {
      jsConfirmPasswordFeedback.textContent = "Passwords do not match.";
      jsConfirmPasswordFeedback.className =
        "validation-feedback invalid-feedback";
      jsConfirmPasswordFeedback.style.display = "block";
      jsConfirmPasswordField.classList.add("is-invalid");
      return false;
    }
  }

  function validateJobseekerEmail() {
    if (!jsEmailField || !jsEmailFeedback) return false;
    const email = jsEmailField.value.trim();

    jsEmailField.classList.remove("is-invalid", "is-valid");
    jsEmailFeedback.style.display = "block";

    if (email === "") {
      jsEmailFeedback.textContent = "Email is required.";
      jsEmailFeedback.className = "validation-feedback invalid-feedback";
      jsEmailField.classList.add("is-invalid");
      return false;
    }

    const gmailRegex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/i;
    if (gmailRegex.test(email)) {
      jsEmailFeedback.textContent = "Valid Gmail format!";
      jsEmailFeedback.className = "validation-feedback valid-feedback";
      jsEmailField.classList.add("is-valid");
      return true;
    } else {
      jsEmailFeedback.textContent =
        "Please enter a valid Gmail address (e.g., username@gmail.com).";
      jsEmailFeedback.className = "validation-feedback invalid-feedback";
      jsEmailField.classList.add("is-invalid");
      return false;
    }
  }

  if (jsPasswordField) {
    jsPasswordField.addEventListener("input", function () {
      validateJobseekerPassword();
      validateJobseekerConfirmPassword(); // Re-check confirm pass
    });
  }
  if (jsConfirmPasswordField) {
    jsConfirmPasswordField.addEventListener(
      "input",
      validateJobseekerConfirmPassword
    );
  }
  if (jsEmailField) {
    jsEmailField.addEventListener("input", validateJobseekerEmail);
  }

  window.finalValidateJobseekerForm = function () {
    let allValid = true;
    if (!validateJobseekerEmail()) allValid = false;
    if (!validateJobseekerPassword()) allValid = false;
    if (!validateJobseekerConfirmPassword()) allValid = false;

    if (jsFullNameField && jsFullNameField.value.trim() === "") {
      alert("Full Name is required.");
      jsFullNameField.focus();
      return false;
    }
    if (jsTitleField && jsTitleField.value.trim() === "") {
      alert("Your Title/Role is required.");
      jsTitleField.focus();
      return false;
    }

    if (!allValid) {
      alert("Please correct the errors in the registration form.");
      return false;
    }
    return true;
  };

  window.clearJobseekerRegForm = function () {
    if (jsRegForm) jsRegForm.reset();
    const fieldsToReset = [
      jsPasswordField,
      jsConfirmPasswordField,
      jsEmailField,
      jsFullNameField,
      jsTitleField,
    ];
    fieldsToReset.forEach((field) => {
      if (field) field.classList.remove("is-invalid", "is-valid");
    });

    if (jsPassLengthRule) updatePasswordRuleUI(jsPassLengthRule, false);
    if (jsPassUpperRule) updatePasswordRuleUI(jsPassUpperRule, false);
    if (jsPassLowerRule) updatePasswordRuleUI(jsPassLowerRule, false);
    if (jsPassNumberRule) updatePasswordRuleUI(jsPassNumberRule, false);
    if (jsPassSpecialRule) updatePasswordRuleUI(jsPassSpecialRule, false);

    if (jsEmailFeedback) {
      jsEmailFeedback.textContent = "";
      jsEmailFeedback.style.display = "none";
    }
    if (jsConfirmPasswordFeedback) {
      jsConfirmPasswordFeedback.textContent = "";
      jsConfirmPasswordFeedback.style.display = "none";
    }
  };

  // --- Code to Re-open Modal and Pre-fill Email on Error Redirect ---
  try {
    const urlParamsInstance = new URLSearchParams(window.location.search);
    const modalToOpenIdValue = urlParamsInstance.get("open_modal");
    const emailAttemptValue = urlParamsInstance.get("email_attempt");
    const viewToOpen = urlParamsInstance.get("view"); // Get the new 'view' parameter

    if (modalToOpenIdValue) {
      const modalElementToOpen = document.getElementById(modalToOpenIdValue);
      if (modalElementToOpen) {
        if (
          typeof bootstrap !== "undefined" &&
          typeof bootstrap.Modal !== "undefined"
        ) {
          const bootstrapModalInstance = new bootstrap.Modal(modalElementToOpen);
          bootstrapModalInstance.show();
          console.log("Attempting to show modal:", modalToOpenIdValue);

          // If view=login, switch the form to the login view
          if (viewToOpen === "login") {
            if (modalToOpenIdValue === "jobseekerRegistrationModal") {
              // Assumes a function `toggleForm` exists to switch the jobseeker modal
              if (typeof toggleForm === "function") {
                toggleForm('login');
              }
            } else if (modalToOpenIdValue === "employerRegistrationModal") {
              // Assumes a function `toggleEmployerForm` exists to switch the employer modal
              if (typeof toggleEmployerForm === "function") {
                toggleEmployerForm('login');
              }
            }
          }

          // This part handles pre-filling the email on registration errors
          if (emailAttemptValue) {
            let targetEmailFieldId = "";
            if (modalToOpenIdValue === "employerRegistrationModal") {
              targetEmailFieldId = "employerEmail";
            } else if (modalToOpenIdValue === "jobseekerRegistrationModal") {
              targetEmailFieldId = "jobseekerEmail";
            }
            if (targetEmailFieldId) {
              const targetEmailField = document.getElementById(targetEmailFieldId);
              if (targetEmailField) {
                targetEmailField.value = emailAttemptValue;
              }
            }
          }
        } else {
          console.error("Bootstrap Modal class not found.");
        }
      }

      // Clean the URL parameters to avoid re-triggering the modal on refresh
      const currentPathClean = window.location.pathname;
      const currentHashClean = window.location.hash;
      history.replaceState(null, "", currentPathClean + currentHashClean);
    }
  } catch (e) {
    console.error("Error in modal re-open logic:", e);
  }
  // --- END OF Code to Re-open Modal ---
}); // End of DOMContentLoaded
