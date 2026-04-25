// ========== Dark/Light Mode Toggle ==========
const modeToggle = document.getElementById("mode-toggle");
if (modeToggle) {
  modeToggle.addEventListener("click", () => {
    document.body.classList.toggle("dark-mode");
  });
}

// ========== فلترة التصنيفات (لصفحة index) ==========
document.querySelectorAll(".category-btn").forEach((btn) => {
  btn.addEventListener("click", function () {
    document
      .querySelectorAll(".category-btn")
      .forEach((b) => b.classList.remove("active"));
    this.classList.add("active");
    const cat = this.dataset.category;
    document.querySelectorAll(".event-item").forEach((item) => {
      item.style.display =
        cat === "all" || item.dataset.category === cat ? "block" : "none";
    });
  });
});

// ========== نموذج الاتصال (لصفحة contact.php) ==========
const contactForm = document.getElementById("contactForm");
if (contactForm) {
  contactForm.addEventListener("submit", function (e) {
    e.preventDefault();

    const name = document.getElementById("name");
    const email = document.getElementById("email");
    const subject = document.getElementById("subject");
    const message = document.getElementById("message");

    const nameError = document.getElementById("nameError");
    const emailError = document.getElementById("emailError");
    const subjectError = document.getElementById("subjectError");
    const messageError = document.getElementById("messageError");

    // إعادة تعيين الأخطاء
    [nameError, emailError, subjectError, messageError].forEach((el) => {
      if (el) el.textContent = "";
    });
    [name, email, subject, message].forEach((el) =>
      el?.classList.remove("is-invalid", "is-valid"),
    );

    let isValid = true;

    if (name && name.value.trim() === "") {
      if (nameError) nameError.textContent = "يرجى إدخال الاسم الكامل.";
      name.classList.add("is-invalid");
      isValid = false;
    } else {
      name?.classList.add("is-valid");
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (email && email.value.trim() === "") {
      if (emailError) emailError.textContent = "يرجى إدخال البريد الإلكتروني.";
      email.classList.add("is-invalid");
      isValid = false;
    } else if (email && !emailPattern.test(email.value.trim())) {
      if (emailError) emailError.textContent = "يرجى إدخال بريد إلكتروني صحيح.";
      email.classList.add("is-invalid");
      isValid = false;
    } else {
      email?.classList.add("is-valid");
    }

    if (subject && subject.value.trim() === "") {
      if (subjectError) subjectError.textContent = "يرجى إدخال موضوع الرسالة.";
      subject.classList.add("is-invalid");
      isValid = false;
    } else {
      subject?.classList.add("is-valid");
    }

    if (message && message.value.trim() === "") {
      if (messageError) messageError.textContent = "يرجى كتابة رسالتك.";
      message.classList.add("is-invalid");
      isValid = false;
    } else if (message && message.value.trim().length < 10) {
      if (messageError)
        messageError.textContent = "الرسالة قصيرة جداً (10 أحرف على الأقل).";
      message.classList.add("is-invalid");
      isValid = false;
    } else {
      message?.classList.add("is-valid");
    }

    if (isValid) {
      contactForm.style.display = "none";
      const successMsg = document.getElementById("successMessage");
      if (successMsg) successMsg.style.display = "block";
      console.log("تم الإرسال:", {
        name: name?.value,
        email: email?.value,
        subject: subject?.value,
        message: message?.value,
      });
    }
  });
}
