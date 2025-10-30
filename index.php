<? 
	$url = "";
	$page = "acasa";
	$page_temp = $_GET['page'];
	if (strlen($page_temp)>1){
		$page = $page_temp;
	}
	if($page=="contact")
		$title="Contactați-ne | Cărămidariu Druță Bunu SCA";
	elseif($page=="despre-noi")
		$title="Despre noi | Cărămidariu Druță Bunu SCA";
	elseif($page=="dreptul-afacerilor")
		$title="Dreptul Afacerilor | Cărămidariu Druță Bunu SCAă";
	elseif($page=="dreptul-civil")
		$title="Dreptul Civil | Cărămidariu Druță Bunu SCA";
	elseif($page=="dreptul-administrativ")
		$title="Dreptul administrativ | Cărămidariu Druță Bunu SCA";
	elseif($page=="av-dr-dan-adrian-caramidariu")
		$title="Av. Dr. Cărămidariu Dan-Adrian | Cărămidariu Druță Bunu SCA";
	elseif($page=="av-dr-maximilian-andrei-druta")
		$title="Av. Dr. Maximilian Andrei Druță | Cărămidariu Druță Bunu SCA";
	elseif($page=="av-dorian-faur")
		$title="Av. Dorian Faur | Cărămidariu Druță Bunu SCA";
	elseif($page=="publicatii")
		$title="Publicații | Cărămidariu Druță Bunu SCA";
	elseif($page=="av-dr-alexandra-bob")
		$title="Av. Dr. Alexandra Bob | Cărămidariu Druță Bunu SCA";
	
	else
		$title="Cărămidariu Druță Bunu SCA";
		
	include("header.php"); 
	
	if($page=="contact")
		include ("contact.php");
	elseif($page=="despre-noi")
		include ("despre-noi.php");
	elseif($page=="dreptul-afacerilor")
		include ("dreptul-afacerilor.php");
	elseif($page=="dreptul-civil")
		include ("dreptul-civil.php");
	elseif($page=="dreptul-administrativ")
		include ("dreptul-administrativ.php");
	elseif($page=="dreptul-penal")
		include ("dreptul-penal.php");
	elseif($page=="av-dr-dan-adrian-caramidariu")
		include ("av-dr-dan-adrian-caramidariu.php");
	elseif($page=="av-dr-maximilian-andrei-druta")
		include ("av-dr-maximilian-andrei-druta.php");
	elseif($page=="av-mihai-bunu")
		include ("av-mihai-bunu.php");
	elseif($page=="av-dr-alexandra-bob")
		include ("av-dr-alexandra-bob.php");
	elseif($page=="av-dorian-faur")
		include ("av-dorian-faur.php");
	elseif($page=="publicatii")
		include ("publicatii.php");
	else
		include ("acasa.php");
		
?>
           
<? include("footer.php"); ?>