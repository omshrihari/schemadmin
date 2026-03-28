<?php $first_part = ''; ?>
<div id="sidebar" class="sidebar">
	<!-- begin sidebar scrollbar -->
	<div data-scrollbar="true" data-height="100%">
		<!-- begin sidebar user -->
		<ul class="nav">
			<li class="nav-profile">
				<a href="javascript:;" data-toggle="nav-profile">
					<div class="cover with-shadow"></div>
					<div class="info">
						Welcome, Admin! <small></small>
					</div>
				</a>
			</li>
		</ul>
		<!-- end sidebar user -->
		<!-- begin sidebar nav -->
		<ul class="nav">
			<li class="nav-header">Navigation</li>
			<?php
			$current_table = $table ?? 'null';
			$current_page = $page ?? 'dashboard';
			$_sidebar = $this->schema['_sidebar'];

			foreach ($_sidebar as $label => $config) {
				if ($config['type'] === 'dropdown') {
					// Check if any submenu item matches the current table to add 'active' class
					$isActive = false;
					foreach ($config as $subLabel => $subConfig) {
						if (is_array($subConfig) && isset($subConfig['source'])) {
							parse_str(parse_url($subConfig['source'], PHP_URL_QUERY), $query);
							if (isset($query['table']) && $query['table'] === $current_table) {
								$isActive = true;
								break;
							}
						}
					}
					echo '<li class="has-sub ' . ($isActive ? 'active' : '') . '">';
					echo '  <a href="javascript:;">';
					echo '      <b class="caret"></b>';
					echo '      <i class="fa fa-folder"></i>';
					echo '      <span>' . htmlspecialchars($label) . '</span>';
					echo '  </a>';
					echo '  <ul class="sub-menu">';
					foreach ($config as $subLabel => $subConfig) {
						if (is_array($subConfig) && isset($subConfig['source'])) {
							echo '<li><a href="' . htmlspecialchars($subConfig['source']) . '">' . htmlspecialchars($subLabel) . '</a></li>';
						}
					}
					echo '  </ul>';
					echo '</li>';
				} else {
					// Default menu (non-dropdown)
					parse_str(parse_url($config['source'], PHP_URL_QUERY), $query);
					$isActive = (isset($query['table']) && $query['table'] === $current_table);
					echo '<li class="' . ($isActive ? 'active' : '') . '">';
					echo '  <a href="' . htmlspecialchars($config['source']) . '">';
					echo '      <i class="fa fa-link"></i>';
					echo '      <span>' . htmlspecialchars($label) . '</span>';
					echo '  </a>';
					echo '</li>';
				}
			}
			?>

			<!-- begin sidebar minify button -->
			<li><a href="javascript:;" class="sidebar-minify-btn" data-click="sidebar-minify"><i
						class="fa fa-angle-double-left"></i></a></li>
			<!-- end sidebar minify button -->
		</ul>
		<!-- end sidebar nav -->
	</div>
	<!-- end sidebar scrollbar -->
</div>
<div class="sidebar-bg"></div>