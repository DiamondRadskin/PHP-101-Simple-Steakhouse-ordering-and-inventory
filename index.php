 <?php
    if($_SERVER["REQUEST_METHOD"] == "POST")
    {
        $fullName = strip_tags($_POST['fullname']);
        $tableNo  = strip_tags($_POST['tableNo']);
        $order    = strip_tags($_POST['order']);

        echo $fullName."<br>";
        echo $tableNo."<br>";
        echo $order."<br>";
        
    }
?>
<html>
    <head>
        <title>steakhouse ordering system 101</title>
    </head>        
    <body>
        <center>
            <form name="ORDER" method="POST">                
                <table border="1" cellpadding="10">
                    <tr>
                        <th><label for="fullname">Full Name:</label></th>
                        <td><input type="text" name="fullname" id="fullname" required></td>
                    </tr>
                    <tr>
                        <th><label for="tableNo">Table No.:</label></th>
                        <td>
                            <select id="tableNo" name="tableNo">
                                <option value="1">Table No. 1</option>
                                <option value="2">Table No. 2</option>
                                <option value="3">Table No. 3</option>
                                <option value="4">Table No. 4</option>
                                <option value="5">Table No. 5</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <th>
                            O<br><BR>
                            R<br><BR>
                            D<br><BR>
                            E<br><BR>
                            R<br><BR>
                        </th>
                        <td>
                            <textarea id="order" name="order" rows="20" cols="70"></textarea><BR><BR><BR>
                            <input type="submit" value="Submit Form! :)">
                        </td>
                    </tr>
                </table>    
            </form>
        </center>
    </body>
</html>

