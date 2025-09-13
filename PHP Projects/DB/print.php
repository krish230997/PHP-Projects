<?php
include("conn.php");


if(isset($_GET['eid']))
{
    $id=$_GET['eid'];

    $q="select * from receipt where id='$id'";

    $res=mysqli_query($conn,$q);

    while($row=mysqli_fetch_array($res))
    {
        $name=$row['name'];
        $dop=$row['dop'];
        $mode=$row['mode'];
        $paid=$row['paid'];
        $balance=$row['balance'];
        ?>
        
        <table border="2" width="50%" cellspacing="5" cellpadding="6">
    
            <tr><th>Name: <?php echo $name; ?></th></tr>
            <tr><th>DOP:  <?php echo $dop; ?></th></tr>
            <tr><th>Mode:  <?php echo $mode; ?></th></tr>
            <tr><th>Paid Amount:    <?php echo $paid; ?></th></tr>
            <tr><th>Balance AMount:<?php echo $balance; ?></th></tr>
            

        <?php        
        
    }
}

?>
</table>

<br><br><br>
<script>
    function fun()
    {
        document.getElementById('btn1').hidden = true;
        window.print();
    }
</script>
<input type="submit" value="Print" id="btn1" onclick="fun()">
