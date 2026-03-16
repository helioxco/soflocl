<?php

if ( !is_active_sidebar( 'sidebar-1' ) ) {
	return;
}
if(is_home()){?>
	<div class="col-lg-4 sticky-sidebar">
		<aside id="secondary" class="widget-area">
			<div class="react-sideabr dynamic-sidebar">
				<?php dynamic_sidebar('sidebar-1');?>
			</div>
		</aside>
	</div>
<?php }
else{ ?>
	<div class="col-lg-4 sticky-sidebar">
		<aside id="secondary" class="widget-area">
			<div class="react-sideabr dynamic-sidebar">
				<?php dynamic_sidebar('sidebar-1');?>
			</div>
		</aside>
		<!-- #secondary --> 
	</div>
<?php
}
?>