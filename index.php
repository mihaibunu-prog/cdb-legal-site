<? 
		$url = "";
		$page = "acasa";
		$page_temp = isset($_GET['page']) ? trim((string)$_GET['page']) : '';
		if ($page_temp !== '' && strlen($page_temp) > 1){
			$page = $page_temp;
		}
	if($page=="contact")
		$title="Contactați-ne | Cărămidariu Druță Bunu SCA";
	elseif($page=="despre-noi")
		$title="Despre noi | Cărămidariu Druță Bunu SCA";
		elseif($page=="dreptul-afacerilor")
			$title="Dreptul Afacerilor | Cărămidariu Druță Bunu SCA";
	elseif($page=="dreptul-civil")
		$title="Dreptul Civil | Cărămidariu Druță Bunu SCA";
	elseif($page=="dreptul-administrativ")
		$title="Dreptul administrativ | Cărămidariu Druță Bunu SCA";
	elseif($page=="dreptul-fiscal"){
		$title="Drept fiscal | Cărămidariu Druță Bunu SCA";
		$meta_description = 'Asistență și reprezentare în drept fiscal: inspecții ANAF, contestații, litigii fiscale, TVA, accize, reîncadrări, eșalonări.';
	}
	elseif($page=="dreptul-muncii"){
		$title="Dreptul muncii | Cărămidariu Druță Bunu SCA";
		$meta_description = 'Consultanță și litigii în dreptul muncii: politici HR, investigații disciplinare, reorganizări și conformitate cu legislația muncii.';
	}
	elseif($page=="asigurari-sociale"){
		$title="Asigurări sociale | Cărămidariu Druță Bunu SCA";
		$meta_description = 'Contestarea deciziilor privind pensii, indemnizații și contribuții sociale. Reprezentare în fața caselor de pensii și a autorităților competente.';
	}
	elseif($page=="drept-contraventional"){
		$title="Drept contravențional | Cărămidariu Druță Bunu SCA";
		$meta_description = 'Asigurăm contestarea proceselor-verbale contravenționale și consilierea preventivă pentru companii și persoane fizice.';
	}
	elseif($page=="gdpr"){
		$title="Protecția datelor (GDPR) | Cărămidariu Druță Bunu SCA";
		$meta_description = 'Audit GDPR, documentație completă și managementul incidentelor de securitate pentru organizații din toate industriile.';
	}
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
	elseif($page=="dreptul-fiscal")
		include ("dreptul-fiscal.php");
	elseif($page=="dreptul-muncii")
		include ("dreptul-muncii.php");
	elseif($page=="asigurari-sociale")
		include ("asigurari-sociale.php");
	elseif($page=="drept-contraventional")
		include ("drept-contraventional.php");
	elseif($page=="gdpr")
		include ("gdpr.php");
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
