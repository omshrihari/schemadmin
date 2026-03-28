<div id="header" class="header navbar-default">
	<!-- begin navbar-header -->
	<div class="navbar-header">
		<a href="index.php" class="navbar-brand "><img src="../uploads/" /></a>
		<button type="button" class="navbar-toggle" data-click="sidebar-toggled">
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
			<span class="icon-bar"></span>
		</button>
	</div>
	<!-- end navbar-header -->

	<!-- begin header-nav -->
	<ul class="navbar-nav navbar-right">
		<li class="dropdown navbar-user">
			<a href="#" class="dropdown-toggle" data-toggle="dropdown">
				<img src="../uploads/" class="bg-light" alt="" />
				<span class="d-none d-md-inline"></span> <b class="caret"></b>
			</a>
			<div class="dropdown-menu dropdown-menu-right">
				<a href="logout.php"
					onClick="if(confirm('Are you sure you want to log out?')){ return true;} else { return false; }"
					class="dropdown-item"><i class="fa fa-sign-out"></i> Log Out</a>
			</div>
		</li>
	</ul>
	<!-- end header navigation right -->
</div>