<?php

        include_once('db.php');

        $sname=$_REQUEST['sname'];
        $smonth=$_REQUEST['smonth'];

        // echo $smonth;
        
        $sql="select * from attendance where name='$sname' and date_format(cd,'%Y-%m')='$smonth'";
        
        // echo $sql;
        $res=execute($sql);
        
        echo "<div class='container bg-info'>";
        echo "<table class='table' style=''>";
        echo "<tr><th>ID</th><th>Name</th><th>Date</th><th>Time</th></tr>";

        $id=1;

        while( $row=$res->fetch_object() )
        {

            echo "<tr>";

            echo "<td>$id</td>";
            echo "<td>$row->name</td>";
            echo "<td>$row->cd</td>";
            echo "<td>$row->ct</td>";
            

            echo "</tr>";

            $id=$id+1;
        }
        echo "</table>";

    ?>
  