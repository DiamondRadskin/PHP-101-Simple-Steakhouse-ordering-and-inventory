<html>
    <head>
        <title>steakhouse ordering system 101</title>
    </head>        
    <body>
        <center>
            <form name="order" method="POST">                
                <table border="1" cellpadding="10">
                    <tr>
                        <th><label for="name">Full Name:</label></th>
                        <td><input type="text" name="name" id="name" required></td>
                    </tr>
                    <tr>
                        <th><label for="section">Table No.:</label></th>
                        <td>
                            <select id="section" name="section">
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
                            <textarea id="Comments" name="Comments" rows="20" cols="70"></textarea><BR><BR><BR>
                            <input type="submit" value="Submit Form! :)">
                        </td>
                    </tr>
                </table>    
            </form>
        </center>
    </body>
</html>