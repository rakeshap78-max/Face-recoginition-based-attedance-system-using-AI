<?php

        include_once('db.php');
        $sql="select * from attendance ";
        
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
  