<?php
$browserCode=include(get_template_directory_uri().'/functions/get_user_browser.php');
if ($browserCode==1){echo '<link rel="stylesheet" type="text/css" href="style-chrome.css">';}
else {echo '        <link rel="stylesheet" type="text/css" href="style-other.css">';   }
?>