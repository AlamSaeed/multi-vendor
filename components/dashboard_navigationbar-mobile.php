		    <style>
      /* Required to toggle dropdown visibility */
.dropdown-content {
  display: none;
  position: absolute;
  background-color: white;
  min-width: 200px;
  z-index: 1;
  box-shadow: 0px 8px 16px rgba(0,0,0,0.2);
  padding: 0;
  margin-top: 32px;
}

.dropdown-content li {
  list-style: none;
}

.dropdown-content a {
  display: block;
  padding: 10px 15px;
  color: #333;
  text-decoration: none;
  display: flex;
  gap: 7px;
}

.dropdown-content a:hover {
  background-color: #f1f1f1;
}

.show {
  display: block;
}

    </style>
        
        <div class="dropdown">
  									<button onclick="myFunction()" class="dropbtn btn btn-warning mb-2"><i class="fas fa-bars pr10"></i> Dashboard Navigation</button>
  									<ul id="myDropdown" class="dropdown-content">
                      <li><a href="page-account-details.php"><span class="flaticon-growth"></span>Account Details</a></li>
                      <li><a href="page-account-order.php"><span class="flaticon-checked-box"></span>Order</a></li>
                      <li><a class="active" href="page-account-address.php"><span class="flaticon-location"></span>Address</a></li>
                      <li><a href="page-account-wishlist.php"><span class="flaticon-badge"></span>Wishlist</a></li>
                      <li><a href="page-account-invoice.php"><span class="flaticon-invoice"></span>Invoices</a></li>
                      <li><a href="page-login.php"><span class="flaticon-exit"></span>Logout</a></li>
  									</ul>
  								</div>
  							</div>
                            <script>
  function myFunction() {
    document.getElementById("myDropdown").classList.toggle("show");
  }

  // Close the dropdown if the user clicks outside of it
  window.onclick = function(event) {
    if (!event.target.matches('.dropbtn') && !event.target.closest('.dropbtn')) {
      var dropdowns = document.getElementsByClassName("dropdown-content");
      for (var i = 0; i < dropdowns.length; i++) {
        var openDropdown = dropdowns[i];
        if (openDropdown.classList.contains("show")) {
          openDropdown.classList.remove("show");
        }
      }
    }
  }
</script>