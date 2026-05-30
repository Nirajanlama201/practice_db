<script src="js/sweetalert.min.js"></script>
<script>
      swal({
  title: "Good job!",
  text: "You clicked the button!",
  icon: "success",
  button: "Aww yiss!",
});
  </script>

  
<?php
if (isset($_SESSION['status']) && $_SESSION['status'] != '') {
?>
  <script>
    swal({
      title: "<?php echo $_SESSION['status'] ?>",
      // text: "You clicked the button!",
      icon: "<?php $_SESSION['status_code'] ?>",
      button: "Aww yiss!",
    });
  </script>
<?php
  unset($_SESSION['status']);
}
?>