  <!-- Bootstrap Link -->
  <script src="../node_modules/bootstrap/dist/js/bootstrap.min.js"></script>
  <script>
    function loadfile(event) {
      let output = document.getElementById("output");
      let reader = new FileReader();

      reader.onload = function() {
        output.src = reader.result;
      }
      
      reader.readAsDataURL(event.target.files[0]);
    }
  </script>
</body>
</html>