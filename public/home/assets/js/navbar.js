
    // Toggle mobile menu
      const mobileMenuButton = document.querySelector(".mobile-menu-button");
      const mobileMenu = document.querySelector(".mobile-menu");

      mobileMenuButton.addEventListener("click", () => {
        mobileMenu.classList.toggle("active");
        const icon = mobileMenuButton.querySelector("svg");

        if (mobileMenu.classList.contains("active")) {
          icon.innerHTML = '<path d="M18 6L6 18M6 6l12 12"/>';
        } else {
          icon.innerHTML = '<path d="M3 12h18M3 6h18M3 18h18"/>';
        }
      });

      // Toggle mobile dropdowns
      document
        .querySelectorAll(".mobile-nav-item .nav-button")
        .forEach((button) => {
          button.addEventListener("click", () => {
            const dropdown = button.nextElementSibling;
            const chevron = button.querySelector(".chevron");

            dropdown.classList.toggle("active");
            chevron.classList.toggle("rotate");
          });
        });
        
        
        function showTab(tabId) {
            // Hide all tab contents
            document.querySelectorAll('.nav-tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Deactivate all tab buttons
            document.querySelectorAll('.nav-tab-button').forEach(button => {
                button.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabId).classList.add('active');
            
            // Activate selected tab button
            event.target.classList.add('active');
        }

