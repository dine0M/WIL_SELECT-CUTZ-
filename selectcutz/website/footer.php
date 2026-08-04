<?php
$site = get_settings($conn);
$ownerPhoto = !empty($site['OwnerPhoto']) ? $site['OwnerPhoto'] : 'assets/uploads/owner.jpeg';
?>
<footer class="footer">

<div>
    <h3 class="gold">
        <?php echo e($site['SiteName'] ?? 'SELECT CUTZ'); ?>
    </h3>



    <p class="small">
      We pride ourselves on delivering quality workmanship, excellent customer care, and styles tailored to each client's needs.
    </p>
</div>

<div>

    <h3 class="gold">Contact</h3>

    <p class="small">
        📍Container 12, 344 Francis Baard St, Pretoria Central, Pretoria, 0002, South Africa
    </p>

    <p class="small">
        📞 Phone: +27 64 842 6381
    </p>

    <p class="small">
        ✉ Email: tshegofatso@gmail.com
    </p>

    <p class="small">
        🕒 Hours: Mon - Sat: 08:00 - 18:00
    </p>

    <a href="https://maps.google.com/?q=12+344+Francis+Baard+St+Pretoria+Central+Pretoria+0002+South+Africa"
       target="_blank"
       class="btn">
       View Location
    </a>

</div>

</footer>

<div style="width:100%; background:black; text-align:center; padding:15px;">
    © 2026 SELECT CUTZ. All Rights Reserved.
</div>