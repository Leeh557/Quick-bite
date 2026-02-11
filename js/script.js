document.addEventListener("DOMContentLoaded", () => {

  // =========================
  // Mobile Navigation Toggle
  // =========================
  const navToggle = document.getElementById("navToggle");
  const mainNav = document.getElementById("mainNav");

  if (navToggle && mainNav) {
    navToggle.addEventListener("click", () => {
      mainNav.classList.toggle("open");
      navToggle.classList.toggle("active");
    });

    // Close nav when clicking a link (mobile)
    mainNav.querySelectorAll("a").forEach(link => {
      link.addEventListener("click", () => {
        mainNav.classList.remove("open");
        navToggle.classList.remove("active");
      });
    });

    // Close nav when clicking outside
    document.addEventListener("click", (e) => {
      if (!navToggle.contains(e.target) && !mainNav.contains(e.target)) {
        mainNav.classList.remove("open");
        navToggle.classList.remove("active");
      }
    });
  }

  // =========================
  // Registration Validation
  // =========================
  const registerForm = document.getElementById("register-form");
  if (registerForm) {
    registerForm.addEventListener("submit", (e) => {
      const password = registerForm.password.value;
      const confirmPassword = registerForm.confirm_password?.value;
      
      if (password.length < 6) {
        e.preventDefault();
        showToast("Password must be at least 6 characters long.", "error");
      }
      
      if (confirmPassword && password !== confirmPassword) {
        e.preventDefault();
        showToast("Passwords do not match!", "error");
      }
    });
  }

  // =========================
  // Login Validation
  // =========================
  const loginForm = document.getElementById("login-form");
  if (loginForm) {
    loginForm.addEventListener("submit", (e) => {
      const username = loginForm.username.value.trim();
      const password = loginForm.password.value.trim();
      if (username === "" || password === "") {
        e.preventDefault();
        showToast("Please fill in both fields.", "error");
      }
    });
  }

  // =========================
  // Menu Search Filter
  // =========================
  const searchBar = document.getElementById("searchBar");
  if (searchBar) {
    searchBar.addEventListener("keyup", () => {
      const term = searchBar.value.toLowerCase();
      document.querySelectorAll(".food-card").forEach(card => {
        const name = card.querySelector("h3").textContent.toLowerCase();
        if (name.includes(term)) {
          card.style.display = "";
          card.style.opacity = "1";
          card.style.transform = "translateY(0)";
        } else {
          card.style.display = "none";
        }
      });
      
      // Show no results message
      const visibleCards = document.querySelectorAll(".food-card[style=''], .food-card:not([style*='display'])");
      const allCards = document.querySelectorAll(".food-card");
      
      if (allCards.length > 0 && visibleCards.length === 0) {
        // Could add a "no results" element here
      }
    });
  }

  // =========================
  // Cart Functionality
  // =========================
  let cartCount = 0;
  const cartCounter = document.getElementById("cart-count");

  document.querySelectorAll(".add-to-cart").forEach(btn => {
    btn.addEventListener("click", () => {
      const productId = btn.dataset.id;
      const productName = btn.dataset.name;

      // Visual feedback
      const originalText = btn.textContent;
      btn.disabled = true;
      btn.innerHTML = '<span class="loading"></span> Adding...';

      fetch("cart.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "product_id=" + productId + "&quantity=1"
      })
      .then(res => res.text())
      .then(data => {
        cartCount++;
        if (cartCounter) {
          cartCounter.textContent = cartCount;
          cartCounter.classList.add("bump");
          setTimeout(() => cartCounter.classList.remove("bump"), 300);
        }
        
        // Button animation
        btn.innerHTML = "✓ Added!";
        btn.style.background = "#28a745";
        
        showToast(productName + " added to cart!", "success");
        
        setTimeout(() => {
          btn.disabled = false;
          btn.textContent = originalText;
          btn.style.background = "";
        }, 1500);
      })
      .catch(() => {
        showToast("Failed to add item. Please try again.", "error");
        btn.disabled = false;
        btn.textContent = originalText;
      });
    });
  });

  // =========================
  // Cart Quantity Buttons
  // =========================
  document.querySelectorAll(".qty-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      const cartItem = btn.closest(".cart-item");
      const cartId = btn.dataset.cartId;
      const qtySpan = cartItem.querySelector(".qty-value");
      let quantity = parseInt(qtySpan.textContent);
      
      if (btn.classList.contains("qty-minus") && quantity > 1) {
        quantity--;
      } else if (btn.classList.contains("qty-plus")) {
        quantity++;
      }
      
      qtySpan.textContent = quantity;
      // Update subtotal and total would go here via AJAX
    });
  });

  // =========================
  // Cart Remove Button
  // =========================
  document.querySelectorAll(".cart-item-remove").forEach(btn => {
    btn.addEventListener("click", () => {
      if (confirm("Remove this item from cart?")) {
        const cartItem = btn.closest(".cart-item");
        cartItem.style.opacity = "0";
        cartItem.style.transform = "translateX(-20px)";
        setTimeout(() => {
          cartItem.remove();
          // Recalculate total would go here
        }, 300);
      }
    });
  });

  // =========================
  // Smooth Scroll for Anchors
  // =========================
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener("click", function (e) {
      e.preventDefault();
      const target = document.querySelector(this.getAttribute("href"));
      if (target) {
        target.scrollIntoView({
          behavior: "smooth",
          block: "start"
        });
      }
    });
  });

  // =========================
  // Fade In Animation on Page Load
  // =========================
  document.body.style.opacity = "0";
  setTimeout(() => {
    document.body.style.transition = "opacity 0.5s ease";
    document.body.style.opacity = "1";
  }, 100);

  // =========================
  // Card Hover Effect Enhancement
  // =========================
  document.querySelectorAll(".food-card").forEach(card => {
    card.addEventListener("mouseenter", () => {
      card.style.transform = "translateY(-8px)";
    });
    card.addEventListener("mouseleave", () => {
      card.style.transform = "translateY(0)";
    });
  });

  // =========================
  // Toast Notification Helper
  // =========================
  window.showToast = function(message, type = "success") {
    // Remove any existing toast
    const existing = document.querySelector(".toast");
    if (existing) existing.remove();

    const toast = document.createElement("div");
    toast.className = "toast toast-" + type;
    toast.innerHTML = message;
    document.body.appendChild(toast);

    // Add animation class
    toast.style.animation = "toastSlideIn 0.4s ease, toastFadeOut 0.4s ease 2.6s forwards";

    setTimeout(() => toast.remove(), 3000);
  };

  // =========================
  // Input Focus Effects
  // =========================
  document.querySelectorAll("input, textarea, select").forEach(input => {
    input.addEventListener("focus", () => {
      input.parentElement.classList.add("focused");
    });
    input.addEventListener("blur", () => {
      input.parentElement.classList.remove("focused");
    });
  });

  // =========================
  // Prevent Form Resubmission on Refresh
  // =========================
  if (window.history.replaceState) {
    window.history.replaceState(null, null, window.location.href);
  }

  // =========================
  // Console Welcome Message
  // =========================
  console.log("%cFood Ordering System", "font-size: 24px; font-weight: bold; color: #e63946;");
  console.log("%cMade by Lee", "font-size: 12px; color: #6c757d;");
});
