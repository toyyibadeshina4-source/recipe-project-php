<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    function e($value)
    {
        return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    }
     $pages = [
    'Ewedu'=>'Ewedu Recipe',
    'Ogbono'=>'Ogbono Recipe',
    'Ila'=>'Ila Recipe',
    'Efo-riro'=>'Efo-riro Recipe',
    'Egusi'=>'Egusi Recipe'
   ];
    ?>
    <form method="GET" action="index.php">
        <select name="page">
            <option value=""> Please Select A Recipe</option>
            <?php foreach($pages as $key=>$value):?>
                <option value="<?php echo e($key);?>"
                <?php if (!empty($_GET['page']) && $_GET['page'] == $key) echo 'selected';?>>
                <?php echo e($value); ?></option>

                 <?php endforeach; ?>
          
        </select>
        <input type="submit" value="Click To View!" />
            </form>
    <?php
  
    if (!empty($_GET['page'])) {
        $page = $_GET['page'];
        if (!empty($pages[$page])){
             echo file_get_contents("pages/{$page}.php");
        }
            
   
    }

    ?>
</body>

</html>