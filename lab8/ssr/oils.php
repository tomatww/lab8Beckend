<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
session_start();
if(!$_SESSION['user']){
    header('Location: login.php');
}
require_once('../app/OilList.php');
require_once('../app/TypeList.php');
require_once('../app/PurposeList.php');
require_once('../app/PropertyList.php');
$typList=new TypeList();
$typList->getAllFromDatabase();
$purList=new PurposeList();
$purList->getAllFromDatabase();
$propList=new PropertyList();
$propList->getAllFromDatabase();
$propArray=$propList->getAsAssocArray();
$a = new OilList();
$item=null;
$itemProps=[];
if($_SERVER['REQUEST_METHOD']=='POST'){
    if($_POST['id']==""){
        $oilid=$a->insertIntoDatabase(['commonName'=>$_POST['commonName'], 
        'oilTypeid'=>$_POST['oilTypeid'],
        'purposeid'=>$_POST['purposeid'], 
]);
    for ($i=0;$i<count($propArray);$i++){
        if(isset($_POST['prop-'.$propArray[$i]['id']])){
            $a->addOilProperty($oilid,$propArray[$i]['id'],$_POST['prop-'.$propArray[$i]['id']]);
        }
    }
    } else{
        $propArray=$propList->getAsAssocArray();
        $a->updateDatabaseById(['id'=>$_POST['id'],
        'commonName'=>$_POST['commonName'], 
        'oilTypeid'=>$_POST['oilTypeid'], 
        'purposeid'=>$_POST['purposeid']]);
        for ($i=0;$i<count($propArray);$i++){
        if(isset($_POST['prop-'.$propArray[$i]['id']])){
            
            $a->updateOilProperty($_POST['id'],$propArray[$i]['id'],$_POST['prop-'.$propArray[$i]['id']]);
        }
        }    
        header('Location: oils.php');
    }
    
    $a->getAllFromDatabase();
} else{
    $a->getAllFromDatabase();
    if(isset($_GET['action'])&&$_GET['action']=='delete'){
        $a->deleteFromDatabaseById($_GET['id']);
        header('Location: oils.php');
    } else if(isset($_GET['action'])&&$_GET['action']=='update'){
        $item=$a->getById($_GET['id']);
        $itemProps=$a->getOilPropertiesById($_GET['id']);
    }
    
}
?>
<html>
    <head>
        <meta charset="utf-8"/>
        <title>Олії</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">    
    </head>
    <body>
        <div class="container">
            <ul class="nav">
                <li><a class="btn btn-outline nav-btn" href="./types.php">Типи</a></li>
                <li><a class="btn btn-outline nav-btn" href="purpose.php">Призначення</a></li>
                <li><a class="btn btn-outline nav-btn" href="properties.php">Характеристики</a></li>
                <li><a class="btn btn-outline nav-btn" href="oils.php">Олії</a></li>
                <li><a class="btn btn-outline nav-btn" href="./logout.php">Вийти</a></li>
            </ul>
            <h1>Олії</h1>
            <div class="row">
                <div class="col-md-8">
                    <form method="GET">
                        <input type="text" required name="search" placeholder="Шукати"/>
                        <button type="submit" class="btn btn-primary">Пошук</button>
                    </form>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Назва</th>
                                <th>Тип</th>
                                <th>Призначення</th>
                                <th>Характеристики</th>
                                <th>Дії</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php echo $a->getAsTableBody();?>
                        </tbody>
                    </table>
                </div>
                <div class="col-md-4">
                    <form method="POST">
                        <p>
                            <input type="text" name="commonName" value="<?php echo $item?$item['commonName']:'';?>" class="form-control" placeholder="Назва" required/>
                        </p>
                        <p>
                            <select name="oilTypeid" class="form-select" placeholder="Тип" required><?php echo $typList->getAsSelectOptions($item?$item['oilTypeid']:'');?></select>
                        </p>
                        <p>
                            <select name="purposeid" class="form-select" placeholder="Призначення" required><?php echo $purList->getAsSelectOptions($item?$item['purposeid']:'');?></select>
                        </p>
                        <?php echo $propList->getAsInputGroup($itemProps); ?>
                        <p>
                            <input type="hidden" name="id" value="<?php echo $item?$item['id']:'';?>"/>
                            <button class="btn btn-success" type="submit">Зберегти</button>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</html>