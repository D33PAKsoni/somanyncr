<!DOCTYPE html>
<html lang="en">
<head>


<style>
   table { page-break-inside:auto }
    tr    { page-break-inside:avoid; page-break-after:auto }
    thead { display:table-header-group }
  td {text-align:center; border: 1px solid black;
    page-break-inside:avoid; page-break-after:auto}
  th {text-align:center; border: 1px solid black;}

</style>
  <h2>Enquire Management</h2>
  <!-- <p>The .table class adds basic styling (light padding and only horizontal dividers) to a table:</p>     -->
        
  <table class="table table-bordered" >
    <thead>
      <tr nobr="true">
        <th><strong>ID</strong></th>
        <th><strong>Name</strong></th>
        <th><strong>Class</strong></th>
        <th><strong>Email ID</strong></th>
        <th><strong>Phone</strong></th>
        <th><strong>School</strong></th>
        <th><strong>Message</strong></th>
        <th><strong>Date</strong></th>
       </tr>
    </thead>
    <tbody>
     <?php foreach($memberDataExcel as $key){?>
      <tr>
      <td><?= $key['id']?></td>
      <td><?= $key['name']?></td>
      <td><?= $key['class']?></td>
      <td><?= $key['phone']?></td>
      <td><?= $key['school']?></td>
      <td><?= $key['email']?></td>
      <td><?= $key['message']?></td>
      <td><?= $key['add_date']?></td>
      </tr>
      <?php }?>
    </tbody>
  </table>
  