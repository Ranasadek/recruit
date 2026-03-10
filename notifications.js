document.addEventListener("DOMContentLoaded", function () {
  const notificationCountBadge = document.getElementById("notification-count");
  const notificationList = document.getElementById("notification-list");
  const notificationDropdown = document.getElementById("notificationDropdown");

  // Function to fetch and display notifications
  function fetchNotifications() {
    // Check if the notification elements exist on the page
    if (!notificationCountBadge || !notificationList) {
      return; // Exit if user is not logged in (no bell icon)
    }

    fetch("get_notifications.php")
      .then((response) => response.json())
      .then((data) => {
        // Update the count badge
        if (data.count > 0) {
          notificationCountBadge.innerText = data.count;
          notificationCountBadge.style.display = "inline";
        } else {
          notificationCountBadge.style.display = "none";
        }

        // Populate the dropdown list
        notificationList.innerHTML = ""; // Clear previous items
        if (data.notifications.length > 0) {
          data.notifications.forEach((notif) => {
            let li = document.createElement("li");
            // Use the link from the database if it exists
            let linkUrl = notif.link ? notif.link : "#";

            // Format the date for better readability
            let date = new Date(notif.created_at);
            let formattedDate =
              date.toLocaleDateString("en-US", {
                month: "short",
                day: "numeric",
                year: "numeric",
              }) +
              " " +
              date.toLocaleTimeString("en-US", {
                hour: "2-digit",
                minute: "2-digit",
              });

            // Set the inner HTML using BACKTICKS (`) and add some Bootstrap classes for style
            li.innerHTML = `<a class="dropdown-item text-wrap" href="${linkUrl}">
                            <div class="fw-bold">${notif.message}</div>
                            <div class="small text-muted">${formattedDate}</div>
                        </a>`;
            notificationList.appendChild(li);
          });
        } else {
          let li = document.createElement("li");
          li.innerHTML =
            '<span class="dropdown-item text-center text-muted">No new notifications</span>';
          notificationList.appendChild(li);
        }
      })
      .catch((error) => console.error("Error fetching notifications:", error));
  }

  // Add click event listener to the bell icon
  if (notificationDropdown) {
    notificationDropdown.addEventListener("click", function () {
      // When dropdown is opened, mark notifications as read
      setTimeout(() => {
        notificationCountBadge.style.display = "none"; // Hide count immediately
      }, 500);

      fetch("mark_as_read.php", { method: "POST" }).catch((error) =>
        console.error("Error marking notifications as read:", error)
      );
    });
  }

  // Fetch notifications when the page loads
  fetchNotifications();

  // Optional: Fetch notifications every 30 seconds
  setInterval(fetchNotifications, 30000);
});
