// quiz_fullscreen_logic.js

// Helper function to request full screen
function requestFullScreen(element) {
  if (element.requestFullscreen) {
    element.requestFullscreen();
  } else if (element.mozRequestFullScreen) {
    // Firefox
    element.mozRequestFullScreen();
  } else if (element.webkitRequestFullscreen) {
    // Chrome, Safari & Opera
    element.webkitRequestFullscreen();
  } else if (element.msRequestFullscreen) {
    // IE/Edge
    element.msRequestFullscreen();
  } else {
    console.warn(
      "Full screen API is not fully supported by this browser or not available."
    );
  }
}

// Handler for full screen exit event
function exitHandler() {
  console.log("exitHandler called. Checking fullscreen status...");

  // Use a small timeout to ensure the browser has fully registered the exit.
  // This can sometimes help with event timing nuances.
  setTimeout(() => {
    // Check if the document is no longer in full-screen mode
    if (
      !document.fullscreenElement &&
      !document.webkitFullscreenElement &&
      !document.mozFullScreenElement &&
      !document.msFullscreenElement
    ) {
      console.log(
        "Browser is no longer in full screen. Initiating exit check..."
      );
      console.log(
        "Current quizActive state (inside timeout):",
        window.quizActive
      );

      // Only submit if the quiz is still active
      if (window.quizActive) {
        alert(
          "You exited full screen mode! Your quiz will now be submitted automatically."
        );
        console.log(
          "Attempting to call submitAnswers due to full screen exit."
        );

        if (typeof window.submitAnswers === "function") {
          window.submitAnswers(null, true); // Call with auto-submit flag
        } else {
          console.error(
            "Error: window.submitAnswers is not a function or not accessible."
          );
        }
      } else {
        console.log(
          "Quiz is not active (or already submitted/ended), not submitting on full screen exit."
        );
      }
    } else {
      console.log("Still in full screen mode, or event triggered prematurely.");
    }
  }, 100); // Small delay, e.g., 100 milliseconds
}

// Add event listeners for full-screen changes
document.addEventListener("fullscreenchange", exitHandler);
document.addEventListener("webkitfullscreenchange", exitHandler); // For WebKit browsers
document.addEventListener("mozfullscreenchange", exitHandler); // For Mozilla Firefox
document.addEventListener("MSFullscreenChange", exitHandler); // For IE/Edge

console.log(
  "Full-screen change listeners attached from quiz_fullscreen_logic.js."
);

// --- Overriding Original Functions ---

const originalStartTest = window.startTest;
console.log("Original startTest stored:", typeof originalStartTest);

window.startTest = async function () {
  console.log(
    "startTest (wrapped) called. Requesting full screen immediately."
  );
  requestFullScreen(document.documentElement);
  console.log("Attempted to request full screen.");

  await originalStartTest();
  console.log(
    "Original startTest completed. Quiz should now be active (quizActive should be true)."
  );
  console.log("window.quizActive after startTest:", window.quizActive); // Confirming state
};

const originalSubmitAnswers = window.submitAnswers;
console.log("Original submitAnswers stored:", typeof originalSubmitAnswers);

window.submitAnswers = async function (event, isAutoSubmit = false) {
  console.log(
    "submitAnswers (wrapped) called. Event:",
    !!event,
    "Auto-submit:",
    isAutoSubmit
  );

  const wasTimeUp = window.timeLeftInSeconds < 0;

  if (window.quizActive) {
    // Use window.quizActive here as well
    clearInterval(window.timerInterval);
    console.log("Timer cleared because quiz was active.");
  }
  window.quizActive = false;
  console.log(
    "window.quizActive set to false (before original submission logic)."
  );

  const submitBtn = document.getElementById("submitBtn");

  if (submitBtn) {
    if (isAutoSubmit) {
      window.disableQuizInputs(true);
      submitBtn.innerText = "Full screen exited - Evaluating...";
      console.log("Full screen exit detected, button text updated.");
    } else if (wasTimeUp) {
      window.disableQuizInputs(true);
      submitBtn.innerText = "Time's Up - Evaluating...";
      console.log("Time's up, button text updated.");
    } else {
      submitBtn.disabled = true;
      submitBtn.innerText = "Evaluating...";
      console.log("Manual submit, button text updated.");
    }
  }

  await originalSubmitAnswers(event);
  console.log("Original submitAnswers logic completed.");

  if (submitBtn) {
    if (isAutoSubmit) {
      submitBtn.innerText = "Full screen exited - Return to Home";
    } else if (wasTimeUp) {
      submitBtn.innerText = "Time Was Up - Return to Home";
    } else {
      submitBtn.innerText = "Answers Submitted - Return to Home";
    }
    submitBtn.disabled = false;
    submitBtn.onclick = () => (window.location.href = "../index.php");
    console.log("Final button state set, onclick assigned.");
  } else {
    window.enableSetupControls();
    console.log("Submit button not found, enabling setup controls.");
  }
};
