


  document.addEventListener("DOMContentLoaded", function() {
    const buttons = document.querySelectorAll(".wrg1");

    function disableOtherButtons(clickedButton) {
      buttons.forEach(function(button) {
        if (button !== clickedButton) {
          button.disabled = true;
        }
      });
    }

    function enableAllButtons() {
      buttons.forEach(function(button) {
        button.disabled = false;
      });
    }

    buttons.forEach(function(button) {
      button.addEventListener("click", function() {
        disableOtherButtons(this);
        // Perform your specific action for the clicked button here
      });
    });

    // If you want to re-enable the buttons under certain conditions, call enableAllButtons() function when needed.
  });

