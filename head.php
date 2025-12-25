

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title><?php echo isset($title) && !empty($title) ? $title : "Default"; ?> </title>
    <?php  if (isset($title) && $title !== "user") {  ?>
    <link rel="stylesheet" href="css/style.css">
     <?php } ?>

    <?php if (isset($title) && $title === "index") { ?>
    <link rel="stylesheet" href="css/index.css">
    <?php } ?>

      <?php if (isset($title) && $title === "user") { ?>
        <link rel="stylesheet" href="css/style-user.css"> 
    <?php } ?>

    <?php if(isset($title) && $title ==="Admin_Dashboard") { ?>
        <link rel="stylesheet" href="css/admin1.css"> 
    <?php } ?>
     <link rel="stylesheet" href="css/navbar1.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        
</head>

