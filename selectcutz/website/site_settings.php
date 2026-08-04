<?php
session_start(); include 'db.php'; if(!isset($_SESSION['admin_id'])){header('Location: login.php');exit;} $site=get_settings($conn); $msg='';
function upload_file($field,$old){
    if(isset($_FILES[$field]) && $_FILES[$field]['error']==0){
        $ext=pathinfo($_FILES[$field]['name'],PATHINFO_EXTENSION);
        $target='assets/uploads/'.time().'_'.$field.'.'.$ext;
        move_uploaded_file($_FILES[$field]['tmp_name'],$target);
        return $target;
    }
    return $old;
}
if($_SERVER['REQUEST_METHOD']=='POST'){
    $logo=upload_file('logo',$site['LogoPath']); $ownerPhoto=upload_file('ownerphoto',$site['OwnerPhoto']);
    $siteName=$_POST['sitename'];$owner=$_POST['owner'];$title=$_POST['title'];$bio=$_POST['bio'];$phone=$_POST['phone'];$email=$_POST['email'];$hours=$_POST['hours'];$address=$_POST['address'];
    $s=$conn->prepare('UPDATE site_settings SET SiteName=?,LogoPath=?,OwnerName=?,OwnerTitle=?,OwnerBio=?,OwnerPhoto=?,ContactPhone=?,ContactEmail=?,BusinessHours=?,Address=? WHERE SettingID=1');
    $s->bind_param('ssssssssss',$siteName,$logo,$owner,$title,$bio,$ownerPhoto,$phone,$email,$hours,$address); $s->execute();
    $msg='<div class="alert">Logo, owner photo and footer updated.</div>'; $site=get_settings($conn);
}
?><!DOCTYPE html><html><head><title>Logo & Owner</title><link rel="stylesheet" href="assets/css/style.css"></head><body><div class="layout"><aside><h2 class="gold">Admin</h2><a href="admin_dashboard.php">Dashboard</a><a href="manage_services.php">Manage Services</a><a class="active" href="site_settings.php">Logo & Owner</a><a href="reports.php">Reports</a><a href="logout.php">Logout</a></aside><main class="dash"><h1>Logo, Owner Photo & Footer</h1><?php echo $msg; ?><form method="POST" enctype="multipart/form-data" class="box"><label>Website Name</label><input name="sitename" value="<?php echo e($site['SiteName']); ?>"><label>Upload Logo</label><input type="file" name="logo"><label>Owner Name</label><input name="owner" value="<?php echo e($site['OwnerName']); ?>"><label>Owner Title</label><input name="title" value="<?php echo e($site['OwnerTitle']); ?>"><label>Owner Bio</label><textarea name="bio"><?php echo e($site['OwnerBio']); ?></textarea><label>Upload Owner Photo</label><input type="file" name="ownerphoto"><label>Phone</label><input name="phone" value="<?php echo e($site['ContactPhone']); ?>"><label>Email</label><input name="email" value="<?php echo e($site['ContactEmail']); ?>"><label>Business Hours</label><input name="hours" value="<?php echo e($site['BusinessHours']); ?>"><label>Address</label><input name="address" value="<?php echo e($site['Address']); ?>"><button class="btn">Save Website Details</button></form></main></div></body></html>
