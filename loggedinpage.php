<?php

    session_start();
    $diaryContent="";

    if (array_key_exists("id", $_COOKIE) && $_COOKIE ['id']) {
        
        $_SESSION['id'] = $_COOKIE['id'];
        
    }

    if (array_key_exists("id", $_SESSION)) {
              
      include("connection.php");
      
      $query = "SELECT first FROM `users` WHERE id = ".mysqli_real_escape_string($link, $_SESSION['id'])." LIMIT 1";
       $row = mysqli_fetch_array(mysqli_query($link, $query));
 

$sql = "SELECT id FROM `users`";
$result = $link->query($sql);


        $test = "SELECT Data.BID,Data.Status,Data.Date,Badges.BadgeName,Badges.BIMG, Badges.BLink,Badges.BEagle FROM `Data` INNER JOIN Badges ON Data.BID = Badges.BID WHERE id = ".mysqli_real_escape_string($link, $_SESSION['id']);
        $result1 = mysqli_query($link, $test);
        $data = [];
        $badgew = mysqli_fetch_assoc($result1, MYSQLI_ASSOC);

 while ($badgew = $result1->fetch_assoc()) {       
$data[] = $badgew;
}


       
        
        mysqli_free_result($result1);
        
        
        
     $diaryContent =$row['first'];
      
    } else {
        
        header("Location: index.php");
        
    }

	include("header.php");

if(isset($_GET['id'])) {
    $fid=$_GET['id'];
   $sesid = $_SESSION['id'];
$selectOption = $_POST['workpls'];
// form
$qry = mysqli_query($link,"SELECT `Status` from `Data` where id= $sesid AND BID = $fid;" );

 $update = mysqli_query($link,"UPDATE `Data` SET `Status` = 'Not Started' WHERE id = $sesid AND BID = $fid;"); 
}

    if(isset($_GET['save']))  {
        $datee = $_GET['datee'];
        $fidd = $_GET['bidd'];
        $sesid = $_SESSION['id'];
     $queryeyry = mysqli_query($link,"UPDATE Data SET `Date` = '$datee' WHERE id = $sesid AND BID = $fidd;"); 
}



if(isset($_GET['tid'])) {
    $fid= $_GET['tid'];
   $sesid = $_SESSION['id'];

$qrey = mysqli_query($link,"DELETE from `Data` where id = $sesid AND BID = $fid;" );

}

if(isset($_GET['hid'])) {
    $fid=$_GET['hid'];
   $sesid = $_SESSION['id'];
$selectOption = $_POST['workpls'];

$qry = mysqli_query($link,"SELECT `Status` from `Data` where id= $sesid AND BID = $fid;" );

 $update = mysqli_query($link,"UPDATE `Data` SET `Status` = 'In Progress' WHERE id = $sesid AND BID = $fid;"); 
}


if(isset($_GET['jid'])) {
    $fid=$_GET['jid'];
   $sesid = $_SESSION['id'];
$selectOption = $_POST['workpls'];
$qry = mysqli_query($link,"SELECT `Status` from `Data` where id= $sesid AND BID = $fid;" );

 $update = mysqli_query($link,"UPDATE `Data` SET `Status` = 'Completed' WHERE id = $sesid AND BID = $fid;"); 
}

?>
<nav class="navi">
<div class="hello"> 
<?php
   echo "Hello " . $diaryContent;
   $data = array_values($data);
    $bimage = $data[0]['BIMG'];
    $bname = $data[3]['BadgeName'];
    $beagle = $data[2]['BEagle'];
    $blink = $data[17]['BLink'];
   

?>  
</div>

<div class="logout"> <a href ='index.php?logout=1'> <button class="btn btn-success-outline" type="submit">Logout</button></a> </div>

</nav>
<div class="left"> 
<form action="/students/aydinm/mysql/Secret%20Diary//loggedinpage.php" method="post" id="form1"> 
<div class="add">
    <h1 class="titlething"> Merit Badges</h1>
    <select class="select" name="Badges" id="badges">
<option value="1">American Business </option>
<option value="2">American Cultures </option>
<option value="3">American Heritage </option>
<option value="4">American Labor </option>
<option value="5">Animal Science </option>
<option value="6">Animation </option>
<option value="7">Archaeology </option>
<option value="8">Archery </option>
<option value="9">Architecture </option>
<option value="10">Art </option>
<option value="11">Astronomy </option>
<option value="12">Athletics </option>
<option value="13">Automotive Maintenance </option>
<option value="14">Aviation </option>
<option value="15">Backpacking </option>
<option value="16">Basketry </option>
<option value="17">Bird Study </option>
<option value="18">Bugling </option>
<option value="19">Camping </option>
<option value="20">Canoeing </option>
<option value="21">Chemistry </option>
<option value="22">Chess </option>
<option value="23">Citizenship in Society </option>
<option value="24">Citizenship in the Community </option>
<option value="25">Citizenship in the Nation </option>
<option value="26">Citizenship in the World </option>
<option value="27">Climbing </option>
<option value="28">Coin Collecting </option>
<option value="29">Collections </option>
<option value="30">Communication </option>
<option value="31">Composite Materials </option>
<option value="32">Cooking </option>
<option value="33">Crime Prevention </option>
<option value="34">Cycling </option>
<option value="35">Dentistry </option>
<option value="36">Digital Technology </option>
<option value="37">Disabilities Awareness </option>
<option value="38">Dog Care </option>
<option value="39">Drafting </option>
<option value="40">Electricity </option>
<option value="41">Electronics </option>
<option value="42">Emergency Preparedness </option>
<option value="43">Energy </option>
<option value="44">Engineering </option>
<option value="45">Entrepreneurship </option>
<option value="46">Environmental Science </option>
<option value="47">Exploration </option>
<option value="48">Family Life </option>
<option value="49">Farm Mechanics </option>
<option value="50">Fingerprinting </option>
<option value="51">Fire Safety </option>
<option value="52">First Aid </option>
<option value="53">Fish and Wildlife Management </option>
<option value="54">Fishing </option>
<option value="55">Fly Fishing </option>
<option value="56">Forestry </option>
<option value="57">Game Design </option>
<option value="58">Gardening </option>
<option value="59">Genealogy </option>
<option value="60">Geocaching </option>
<option value="61">Geology </option>
<option value="62">Golf </option>
<option value="63">Graphic Arts </option>
<option value="64">Hiking </option>
<option value="65">Home Repairs </option>
<option value="66">Horsemanship </option>
<option value="67">Indian Lore </option>
<option value="68">Insect Study </option>
<option value="69">Inventing </option>
<option value="70">Journalism </option>
<option value="71">Kayaking </option>
<option value="72">Landscape Architecture </option>
<option value="73">Law </option>
<option value="74">Leatherwork </option>
<option value="75">Lifesaving </option>
<option value="76">Mammal Study </option>
<option value="77">Medicine </option>
<option value="78">Metalwork </option>
<option value="79">Mining in Society </option>
<option value="80">Model Design and Building </option>
<option value="81">Motorboating </option>
<option value="82">Moviemaking </option>
<option value="83">Music </option>
<option value="84">Nature </option>
<option value="85">Nuclear Science </option>
<option value="86">Oceanography </option>
<option value="87">Orienteering </option>
<option value="88">Painting </option>
<option value="89">Personal Fitness </option>
<option value="90">Personal Management </option>
<option value="91">Pets </option>
<option value="92">Photography </option>
<option value="93">Pioneering </option>
<option value="94">Plant Science </option>
<option value="95">Plumbing </option>
<option value="96">Pottery </option>
<option value="97">Programming </option>
<option value="98">Public Health </option>
<option value="99">Public Speaking </option>
<option value="100">Pulp and Paper </option>
<option value="101">Radio </option>
<option value="102">Railroading </option>
<option value="103">Reading </option>
<option value="104">Reptile and Amphibian Study </option>
<option value="105">Rifle Shooting </option>
<option value="106">Robotics </option>
<option value="107">Rowing </option>
<option value="108">Safety </option>
<option value="109">Salesmanship </option>
<option value="110">Scholarship </option>
<option value="111">Scouting Heritage </option>
<option value="112">Scuba </option>
<option value="113">Sculpture </option>
<option value="114">Search and Rescue </option>
<option value="115">Shotgun Shooting </option>
<option value="116">Signs, Signals, and Codes </option>
<option value="117">Skating </option>
<option value="118">Small Boat Sailing </option>
<option value="119">Snow Sports </option>
<option value="120">Soil and Water Conservation </option>
<option value="121">Space Exploration </option>
<option value="122">Sports </option>
<option value="123">Stamp Collecting </option>
<option value="124">Surveying </option>
<option value="125">Sustainability </option>
<option value="126">Swimming </option>
<option value="127">Textile </option>
<option value="128">Theater </option>
<option value="129">Traffic Safety </option>
<option value="130">Truck Transportation </option>
<option value="131">Veterinary Medicine </option>
<option value="132">Water Sports </option>
<option value="133">Weather </option>
<option value="134">Welding </option>
<option value="135">Whitewater </option>
<option value="136">Wilderness Survival </option>
<option value="137">Wood Carving </option>
<option value="138">Woodwork </option>
</select>
</form>

 <button type="submit" form="form1" value="Submit" onclick="Add()" >Add To Tracker</button>   
</div>
<img class="sash" src="https://upload.wikimedia.org/wikipedia/en/a/a8/Merit_badge_sash.png">
</div>
<div class="main">
  <?php
  
  
  echo"<table border='1' width='800px'class='table'>";
  
echo"<tr id='toprow'><td>BadgeName</td><td>Eagle Required</td><td>Requirements</td><td>Status</td><td>Date of Completion</td><td>Delete</td></tr>";
$length = count($data);
for ($x = 0; $x < $length; $x++) {
    echo"<tr><td width='250px'><img width='100px'src='{$data[$x]['BIMG']}'<br><br>{$data[$x]['BadgeName']}</td>
    <td width='200px' >{$data[$x]['BEagle']}</td>
    <td><a target= '_blank' href='{$data[$x]['BLink']}'>Requirements</a></td>
    <td id='stext'width='400px'>{$data[$x]['Status']}<br><br>
    <br>
    <a onclick='this.disabled=true' href='https://ninja-projects.com/students/aydinm/mysql/Secret%20Diary//loggedinpage.php?id=".$data[$x]['BID']." ' class='not'>Not Started</a>
    <a onclick='this.disabled=true' href='https://ninja-projects.com/students/aydinm/mysql/Secret%20Diary//loggedinpage.php?hid=".$data[$x]['BID']." ' class='prog'>In Progress</a>
    <a onclick='this.disabled=true' href='https://ninja-projects.com/students/aydinm/mysql/Secret%20Diary//loggedinpage.php?jid=".$data[$x]['BID']." ' class='comp'>Completed</a>
    
    </td>
    <td>
    {$data[$x]['Date']}
    <form action='https://ninja-projects.com/students/aydinm/mysql/Secret%20Diary//loggedinpage.php?id=''method='POST'> 
    <input type='text' id='myDate' name='datee'>
    <input type='hidden' id='myDateTwo' name='bidd' value='{$data[$x]['BID']}'>
    
    <button type='submit' name='save'>Save</button>
    
    </form>
  
 
    </td>
    
    
    <td>
    <a onclick='this.disabled=true' href='https://ninja-projects.com/students/aydinm/mysql/Secret%20Diary//loggedinpage.php?tid=".$data[$x]['BID']." ' class='delete'>Delete</a>  </td>
    </tr>";
}
  ?>

</div>
<?php
    
    include("footer.php");
?>

<script>
var form = document.getElementById("form1"); function handleForm(event) {     event.preventDefault(); }  form.addEventListener('submit', handleForm);

//java section



function Add() {
var table = document.getElementById("table");
</script>
<?php
$sesid = $_SESSION['id'];
$selected = $_POST['Badges'];
 $insert = mysqli_query($link,"INSERT INTO `Data`(`id`, `BID`, `Status`) VALUES ('$sesid','$selected','Not Started')");
?>
<script>
}
</script>

<script>
function updateStatus(pid,pbid){
    </script>
    <?php
$sesid = $_SESSION['id'];
$selectOption = $_POST['workpls'];
// form

 $update = mysqli_query($link,"UPDATE `Data` SET `Status` = '$selectOption' WHERE id = $sesid AND BID = pbid;");
 $update1 = mysqli_query($link,"UPDATE `Data` SET `Date` = '2006/24/03' WHERE id = $sesid AND BID = pbid;");
echo $selectOption;

?>
<script>
   alert(<?php $selectOption ?>);
    alert(<?php $qry ?>);
  //  alert(pid);
   // alert(pbid);
}

</script>



<script>
if ( window.history.replaceState ) {
  window.history.replaceState( null, null, window.location.href );
}
</script>
