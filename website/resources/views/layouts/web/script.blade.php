<!-- JavaScript libraries -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.4/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{asset('assets/lib/wow/wow.min.js')}}"></script>
<script src="{{asset('assets/lib/easing/easing.min.js')}}"></script>
<script src="{{asset('assets/lib/waypoints/waypoints.min.js')}}"></script>
<script src="{{asset('assets/lib/counterup/counterup.min.js')}}"></script>
<script src="{{asset('assets/lib/lightbox/js/lightbox.min.js')}}"></script>
<script src="{{asset('assets/lib/owlcarousel/owl.carousel.min.js')}}"></script>


<!-- Template Javascript -->
<script src="{{asset('assets/js/main.js')}}"></script>
<!-- Toastr JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    function openApplyModal(jobId) {
      document.getElementById('job_id').value = jobId;
      var applyModal = new bootstrap.Modal(document.getElementById('applyModal'));
      applyModal.show();
    }
  
    document.getElementById('jobApplicationForm').addEventListener('submit', function (event) {
      event.preventDefault();
      
      var form = this;
      var submitButton = form.querySelector('button[type="submit"]');
      submitButton.disabled = true;
      submitButton.innerHTML = 'Submitting...';
      // alert('Your application has been successfully submitted!');
      
      var formData = new FormData(this);

      fetch("{{ route('career.apply') }}", {
        method: "POST",
        body: formData,
        headers: {
          "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
        }
      })
      .then(response => response.json())
      .then(data => {
        alert(data.message);
        location.reload();
      })
      .catch(error => {
          console.error("Error:", error);
          submitButton.disabled = false;
          submitButton.innerHTML = 'Submit Application';
      });
    });
  </script>