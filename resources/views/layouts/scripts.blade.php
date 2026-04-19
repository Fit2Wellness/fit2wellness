<!-- jQuery -->
<script src="{{ asset('public/js/jquery.min.js') }}"></script>

<!-- Popper JS -->
<script src="{{ asset('public/js/popper.min.js') }}"></script>

<!-- Bootstrap -->
<script src="{{ asset('public/js/bootstrap.min.js') }}"></script>

<!-- Core JS -->
<script src="{{ asset('public/js/core.min.js') }}"></script>

<!-- Custom Scripts -->
<script src="{{ asset('public/js/main.js') }}"></script>

<!-- Form Plugins JS -->
<script src="{{ asset('public/quform/js/plugins.js') }}"></script>

<!-- Form Scripts JS -->
<script src="{{ asset('public/quform/js/scripts.js') }}"></script>

<!-- Google reCAPTCHA Enterprise -->
<script src="https://www.google.com/recaptcha/enterprise.js?render=6Lc_Dr4sAAAAAN2sJPLq2ZLbAJgvzJBp6rFudpDX"></script>
<script>
  function onAppointmentSubmit(token) {
    const form = document.getElementById('appointment-form');

    if (!form) {
      return;
    }

    if (!form.checkValidity()) {
      form.classList.add('was-validated');
      return;
    }

    form.submit();
  }
</script>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-0M7C7Y16PD"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-0M7C7Y16PD');
</script>
