<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  <section class="content-header">
    <h1>Dashboard</h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-dashboard"></i> Home</a></li>
      <li class="active">Dashboard</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    
    <?php if ($is_admin == true): ?>
      <!-- ADMIN DASHBOARD -->
      <div class="row">
        <!-- Total Items -->
        <div class="col-lg-3 col-xs-6">
          <div class="small-box bg-purple">
            <div class="inner">
              <h3><?php echo $total_brands ?></h3>
              <h4><b>Total Items</b></h4>
            </div>
            <div class="icon">
              <i class="fa fa-cubes"></i>
            </div>
            <a href="<?php echo base_url('Controller_Items/') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Total Category -->
        <div class="col-lg-3 col-xs-6">
          <div class="small-box bg-teal">
            <div class="inner">
              <h3><?php echo $total_category ?></h3>
              <h4><b>Total Category</b></h4>
            </div>
            <div class="icon">
              <i class="fa fa-th"></i>
            </div>
            <a href="<?php echo base_url('Controller_Category/') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Total Elements -->
        <div class="col-lg-3 col-xs-6">
          <div class="small-box bg-yellow">
            <div class="inner">
              <h3><?php echo $total_attribures; ?></h3>
              <h4><b>Total Elements</b></h4>
            </div>
            <div class="icon">
              <i class="fa fa-files-o"></i>
            </div>
            <a href="<?php echo base_url('Controller_Element/') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>

      <div class="row">
        <!-- Total Documentation -->
        <div class="col-lg-3 col-xs-6">
          <div class="small-box bg-primary">
            <div class="inner">
              <h3><?php echo $total_products ?></h3>
              <h4><b>Total Documentation</b></h4>
            </div>
            <div class="icon">
              <i class="fa fa-cube"></i>
            </div>
            <a href="<?php echo base_url('Controller_Products/') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Total Members -->
        <div class="col-lg-3 col-xs-6">
          <div class="small-box bg-aqua">
            <div class="inner">
              <h3><?php echo $total_users; ?></h3>
              <h4><b>Total Members</b></h4>
            </div>
            <div class="icon">
              <i class="fa fa-users"></i>
            </div>
            <a href="<?php echo base_url('Controller_Members/') ?>" class="small-box-footer">More Info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>
      </div>
    
    <?php else: ?>
      <!-- USER DASHBOARD -->
      <div class="row">
        <div class="col-md-12">
          <div class="callout callout-info">
            <h4>Welcome, <?php echo $_SESSION['username']; ?>!</h4>
            <p>You are logged in as a standard user. Below is a summary of your account.</p>
          </div>
        </div>
      </div>

      <div class="row">
        <!-- Example: Total Documentation visible to user -->
        <div class="col-lg-4 col-xs-6">
          <div class="small-box bg-primary">
            <div class="inner">
              <h3><?php echo $total_products ?></h3>
              <h4><b>Your Documents</b></h4>
            </div>
            <div class="icon">
              <i class="fa fa-cube"></i>
            </div>
            <a href="<?php echo base_url('Controller_Products/') ?>" class="small-box-footer">View Docs <i class="fa fa-arrow-circle-right"></i></a>
          </div>
        </div>

        <!-- Example: Optional box -->
        <div class="col-lg-4 col-xs-6">
          <div class="small-box bg-green">
            <div class="inner">
              <h3>✓</h3>
              <h4><b>Account Active</b></h4>
            </div>
            <div class="icon">
              <i class="fa fa-check-circle"></i>
            </div>
            <a href="#" class="small-box-footer">Account Info</a>
          </div>
        </div>
      </div>

    <?php endif; ?>
  </section>
</div>

<script type="text/javascript">
  $(document).ready(function() {
    $("#dashboardMainMenu").addClass('active');
  }); 
</script>
