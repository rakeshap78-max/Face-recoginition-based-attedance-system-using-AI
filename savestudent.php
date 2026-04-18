<?php

    include_once('db.php');

    echo "<h1>Welcome</h1>";

    $name=$_REQUEST['name'];

    
   


    $sql="select * from attendance where name='$name' and cd=current_date()";
    
    $res=execute( $sql );
    $row=$res->fetch_object();

    if(isset($row))
    {

        return;
    }


    $sql="insert into attendance(name,cd,ct) values('$name',current_date(),current_time())";

    execute($sql);
    
    echo "Ok saved";
   

?>