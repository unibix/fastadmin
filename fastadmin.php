<?php
    if(isset($_SESSION['auth']) && $_SESSION['auth']) {
    ?>
    <div style="position:fixed;bottom:2rem;left: 6rem;" ><a style="box-shadow: 0 0 10px black;padding: 0.7rem;"  href="/admin/pages/edit/<?=$this->component['info']['id']?>" target="_blank"><?=$this->component['info']['id']?></a></div>
    <?php
    }
    
  ?>
