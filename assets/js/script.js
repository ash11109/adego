$(document).ready(function () {
  // Navbar scroll elevation
  function updateNavbar() {
    if ($(window).scrollTop() > 20) {
      $("#mainNavbar").addClass("navbar-scrolled");
    } else {
      $("#mainNavbar").removeClass("navbar-scrolled");
    }
  }
  updateNavbar();
  $(window).on("scroll", updateNavbar);

  // Smooth scroll reveal using IntersectionObserver with fallback
  const revealElements = document.querySelectorAll(".animatedFadeInUp");
  if ("IntersectionObserver" in window) {
    const observer = new IntersectionObserver(
      (entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("scroll-active");
            obs.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.06, rootMargin: "0px 0px -20px 0px" }
    );
    revealElements.forEach((el) => observer.observe(el));
  } else {
    revealElements.forEach((el) => el.classList.add("scroll-active"));
  }

  // Lightbox preview for gallery cards & certificate cards
  $(document).on("click", ".gallery img, .gallery-card img, .certificate-card", function () {
    let imgEl = $(this).is("img") ? $(this) : $(this).find("img").first();
    let imgSrc = imgEl.attr("src");
    let imgAlt = imgEl.attr("alt") || "Image Preview";

    if (imgSrc) {
      $("#modalImage").attr("src", imgSrc).attr("alt", imgAlt);
      const $title = $("#imageModalLabel");
      if ($title.length) {
        $title.text(imgAlt);
      }
    }
  });

  // Gallery category filter buttons
  $(document).on("click", ".gallery-filter-btn", function () {
    const filter = $(this).data("filter");
    $(".gallery-filter-btn").removeClass("active");
    $(this).addClass("active");

    if (filter === "all") {
      $(".gallery-category-section").fadeIn(200);
    } else {
      $(".gallery-category-section").hide();
      $('.gallery-category-section[data-category="' + filter + '"]').fadeIn(200);
    }
  });
});

// Custom Functions -------------------------------------------------------------------------------------

function validateFile(inputElement, allowedTypes, maxSizeMB) {
  let file = inputElement.files[0];

  if (!file) {
    return true;
  }

  let fileName = file.name.toLowerCase();
  let extension = fileName.split(".").pop();

  if (!allowedTypes.includes(extension)) {
    return "Only " + allowedTypes.join(", ").toUpperCase() + " files are allowed.";
  }

  let maxSize = maxSizeMB * 1024 * 1024;

  if (file.size > maxSize) {
    return "File size must be less than " + maxSizeMB + "MB.";
  }

  return true;
}

function showFormMessage(type, message) {
  const msgContainer = document.getElementById("msg");
  if (!msgContainer) return;

  const alertClass = type === "success" ? "alert-success" : "alert-danger";
  const label = type === "success" ? "Success!" : "Error!";

  msgContainer.innerHTML = `
    <div class="alert ${alertClass} alert-dismissible fade show mt-3" role="alert">
      <strong>${label}</strong> ${message}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  `;
  msgContainer.scrollIntoView({ behavior: "smooth", block: "nearest" });
}

// Contact Us Application -------------------------------------------------------------------------------

$("#contact-form").submit(async function (e) {
  e.preventDefault();

  const $form = $(this);
  const $btn = $("#contact-btn");
  const btnText = $btn.html();

  $btn.prop("disabled", true).html('<i class="fas fa-spinner fa-spin me-2"></i>Sending...');

  try {
    let formData = new FormData(this);
    formData.append("action", "website_contact_us");

    let response = await fetch(API, {
      method: "POST",
      body: formData,
    });

    if (!response.ok) {
      throw new Error("Server error");
    }

    let result = await response.json();

    if (result.status == 1) {
      showFormMessage("success", result.msg);
      $form[0].reset();
    } else {
      showFormMessage("error", result.msg);
    }
  } catch (error) {
    showFormMessage("error", "Failed to send message. Please try again later.");
  } finally {
    $btn.prop("disabled", false).html(btnText);
  }
});

// Job Application ------------------------------------------------------------------------------------

$("#career-application-form").submit(async function (e) {
  e.preventDefault();

  const $form = $(this);
  const $btn = $("#career-btn");
  const btnText = $btn.html();

  if ($("#resume")[0] && $("#resume")[0].files[0]) {
    let validationResult = validateFile($("#resume")[0], ["pdf"], 2);

    if (validationResult !== true) {
      showFormMessage("error", validationResult);
      return;
    }
  }

  $btn.prop("disabled", true).html('<i class="fas fa-spinner fa-spin me-2"></i>Submitting...');

  try {
    let formData = new FormData(this);
    formData.append("action", "save_career_application");

    let response = await fetch(API, {
      method: "POST",
      body: formData,
    });

    if (!response.ok) {
      throw new Error("Server error");
    }

    let result = await response.json();

    if (result.status == 1) {
      showFormMessage("success", result.msg);
      $form[0].reset();
    } else {
      showFormMessage("error", result.msg);
    }
  } catch (error) {
    showFormMessage("error", "Failed to submit job application. Please try again later.");
  } finally {
    $btn.prop("disabled", false).html(btnText);
  }
});
