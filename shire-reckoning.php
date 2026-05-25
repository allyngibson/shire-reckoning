<?php 
/* 
Plugin Name: Shire Reckoning
Plugin URI: http://www.allyngibson.com/?page_id=974
Description: Generates dates according to the Hobbit calendar.
Version: 1.00
Author: Allyn Gibson
Author URI: http://www.allyngibson.com/
*/ 

function shire_reckoning( $date='auto',$print=true ) {
	global $post,$comment,$single;
	if ($date=='now') {
		$day = date('j');
		$month = date('m');
		$year = date('Y');
	} else if ($date='auto') {
		if (1 == $single) {
			if ($comment)
				$usecomment = 1;			
			else
				$usepost = 1;
		} else {
			$usepost = 1;
		}
	} else if ($date=='post')
		$usepost = 1;
	else if ($date=='comment')
		$usecomment = 1;

	if ($usecomment) {
		$dd = explode(" ",$comment->comment_date);
		$d = explode("-",$dd[0]);
		$day = $d[2]; 
		$month = $d[1];
		$year = $d[0];
	} else if ($usepost) {
		$dd = explode(" ",$post->post_date);
		$d = explode("-",$dd[0]);
		$day = $d[2]; 
		$month = $d[1];
		$year = $d[0];
	}

	$leap = 0;
	if ( $year % 4 == 0 ) $leap = 1;
	if ( $year % 100 == 0 ) $leap = 0;
	if ( $year % 400 == 0 ) $leap = 1;

	$julian_date = 0;
	if ( $month == 2 ) $julian_date = 31;
	if ( $month == 3 ) $julian_date = 59;
	if ( $month == 4 ) $julian_date = 90;
	if ( $month == 5 ) $julian_date = 120;
	if ( $month == 6 ) $julian_date = 151;
	if ( $month == 7 ) $julian_date = 181;
	if ( $month == 8 ) $julian_date = 212;
	if ( $month == 9 ) $julian_date = 243;
	if ( $month == 10 ) $julian_date = 273;
	if ( $month == 11 ) $julian_date = 304;
	if ( $month == 12 ) $julian_date = 334;
	$julian_date = $julian_date + $day;
	if ( $month > 2 ) $julian_date = $julian_date + $leap;

	$shire_julian = $julian_date + 11;
	if ( $shire_julian > ( 365 + $leap )) $shire_julian = $shire_julian - ( 365 + $leap );
	$shire_day = 0;
	$shire_month = 0;
	if ( $shire_julian == 1 )
	{
		$shire_day = 2;
		$shire_month = 12;
	}
	if ( $shire_julian == 182 )
	{
		$shire_day = 1;
		$shire_month = 13;
	}
	if ( $shire_julian == 183 ) $shire_month = 14;
	if ( $shire_julian == ( 184 + $leap ))
	{
		$shire_day = 2;
		$shire_month = 13;
	}
	if ( ( $shire_julian == 184) and ($leap == 1) ) $shire_month = 15;
	if ( $shire_month == 0 )
	{
		$shire_juke = $shire_julian - 1;
		if ( $shire_juke > ( $leap + 182 )) $shire_juke = $shire_juke - ( 3 + $leap );
		$remainder = $shire_juke % 30;
		$shire_month = ($shire_juke - $remainder) / 30;
		$shire_day = $shire_juke - ( $shire_month * 30 );
		if ( $shire_day == 0 )
		{
			$shire_day = 30;
			$shire_month = $shire_month - 1;
			if ( $shire_month == -1 ) $shire_month = 11;
		}
	}
	if ( $shire_month == 0 ) $shire_month_name = "Afteryule";
	if ( $shire_month == 1 ) $shire_month_name = "Solmath";
	if ( $shire_month == 2 ) $shire_month_name = "Rethe";
	if ( $shire_month == 3 ) $shire_month_name = "Astron";
	if ( $shire_month == 4 ) $shire_month_name = "Thrimidge";
	if ( $shire_month == 5 ) $shire_month_name = "Forelithe";
	if ( $shire_month == 6 ) $shire_month_name = "Afterlithe";
	if ( $shire_month == 7 ) $shire_month_name = "Wedmath";
	if ( $shire_month == 8 ) $shire_month_name = "Halimath";
	if ( $shire_month == 9 ) $shire_month_name = "Winterfilth";
	if ( $shire_month == 10 ) $shire_month_name = "Blotmath";
	if ( $shire_month == 11 ) $shire_month_name = "Foreyule";
	if ( $shire_month == 12 ) $shire_month_name = "Yule";
	if ( $shire_month == 13 ) $shire_month_name = "Lithe";
	if ( $shire_month == 14 ) $shire_month_name = "Midyear's Day";
	if ( $shire_month == 15 ) $shire_month_name = "Overlithe";
	$shire_date = $shire_day.' '.$shire_month_name;
	if ( $shire_month > 13 ) $shire_date = $shire_month_name;
	$weekday = 0;
	if ( $shire_julian > 182 ) $shire_julian = $shire_julian - 1 - $leap;
	$weekday = $shire_julian % 7;
	if ( $weekday == 0 ) $shire_weekday = "Highday, ";
	if ( $weekday == 1 ) $shire_weekday = "Sterday, ";
	if ( $weekday == 2 ) $shire_weekday = "Sunday, ";
	if ( $weekday == 3 ) $shire_weekday = "Monday, ";
	if ( $weekday == 4 ) $shire_weekday = "Trewsday, ";
	if ( $weekday == 5 ) $shire_weekday = "Hevensday, ";
	if ( $weekday == 6 ) $shire_weekday = "Mersday, ";
	if ( $shire_month == 14 or $shire_month == 15 ) $shire_weekday = "";
	$shire_reckoning = $shire_weekday.$shire_date;
	if ( $date == 'post' ) $shire_reckoning = $shire_reckoning.' '.$year.' CE';
	if ( $date == 'comment' ) $shire_reckoning = $shire_reckoning.' '.$year.' CE';
	if ( $date == 'auto' ) $shire_reckoning = $shire_reckoning.' '.$year.' CE';
	if ( $print ) echo( $shire_reckoning );
	return ( $shire_reckoning );
}

function shire_reckoning2( $month = 0, $day = 0, $year = 0, $info = true ) {
	if ( $day == 0 ) $day = date('j');
	if ( $month == 0 ) $month = date('m');
	if ( $year == 0 ) $year = date('y');
	$leap = 0;
	if ( $year % 4 == 0 ) $leap = 1;
	if ( $year % 100 == 0 ) $leap = 0;
	if ( $year % 400 == 0 ) $leap = 1;
	$julian_date = 0;
	if ( $month == 2 ) $julian_date = 31;
	if ( $month == 3 ) $julian_date = 59;
	if ( $month == 4 ) $julian_date = 90;
	if ( $month == 5 ) $julian_date = 120;
	if ( $month == 6 ) $julian_date = 151;
	if ( $month == 7 ) $julian_date = 181;
	if ( $month == 8 ) $julian_date = 212;
	if ( $month == 9 ) $julian_date = 243;
	if ( $month == 10 ) $julian_date = 273;
	if ( $month == 11 ) $julian_date = 304;
	if ( $month == 12 ) $julian_date = 334;
	$julian_date = $julian_date + $day;
	if ( $month > 2 ) $julian_date = $julian_date + $leap;
	$shire_julian = $julian_date + 11;
	if ( $shire_julian > ( 365 + $leap )) $shire_julian = $shire_julian - ( 365 + $leap );
	$shire_day = 0;
	$shire_month = 0;
	if ( $shire_julian == 1 )
	{
		$shire_day = 2;
		$shire_month = 12;
	}
	if ( $shire_julian == 182 )
	{
		$shire_day = 1;
		$shire_month = 13;
	}
	if ( $shire_julian == 183 ) $shire_month = 14;
	if ( $shire_julian == ( 184 + $leap ))
	{
		$shire_day = 2;
		$shire_month = 13;
	}
	if ( ( $shire_julian == 184) and ($leap == 1) ) $shire_month = 15;
	if ( $shire_month == 0 )
	{
		$shire_juke = $shire_julian - 1;
		if ( $shire_juke > ( $leap + 182 )) $shire_juke = $shire_juke - ( 3 + $leap );
		$remainder = $shire_juke % 30;
		$shire_month = ($shire_juke - $remainder) / 30;
		$shire_day = $shire_juke - ( $shire_month * 30 );
		if ( $shire_day == 0 )
		{
			$shire_day = 30;
			$shire_month = $shire_month - 1;
			if ( $shire_month == -1 ) $shire_month = 11;
		}
	}
	if ( $shire_month == 0 ) $shire_month_name = "Afteryule";
	if ( $shire_month == 1 ) $shire_month_name = "Solmath";
	if ( $shire_month == 2 ) $shire_month_name = "Rethe";
	if ( $shire_month == 3 ) $shire_month_name = "Astron";
	if ( $shire_month == 4 ) $shire_month_name = "Thrimidge";
	if ( $shire_month == 5 ) $shire_month_name = "Forelithe";
	if ( $shire_month == 6 ) $shire_month_name = "Afterlithe";
	if ( $shire_month == 7 ) $shire_month_name = "Wedmath";
	if ( $shire_month == 8 ) $shire_month_name = "Halimath";
	if ( $shire_month == 9 ) $shire_month_name = "Winterfilth";
	if ( $shire_month == 10 ) $shire_month_name = "Blotmath";
	if ( $shire_month == 11 ) $shire_month_name = "Foreyule";
	if ( $shire_month == 12 ) $shire_month_name = "Yule";
	if ( $shire_month == 13 ) $shire_month_name = "Lithe";
	if ( $shire_month == 14 ) $shire_month_name = "Midyear's Day";
	if ( $shire_month == 15 ) $shire_month_name = "Overlithe";
	$shire_date = $shire_day.' '.$shire_month_name;
	if ( $shire_month > 13 ) $shire_date = $shire_month_name;
	$weekday = 0;
	if ( $shire_julian > 183 ) $shire_julian = $shire_julian - 1 - $leap;
	$weekday = $shire_julian % 7;
	if ( $weekday == 0 ) $shire_weekday = "Highday, ";
	if ( $weekday == 1 ) $shire_weekday = "Sterday, ";
	if ( $weekday == 2 ) $shire_weekday = "Sunday, ";
	if ( $weekday == 3 ) $shire_weekday = "Monday, ";
	if ( $weekday == 4 ) $shire_weekday = "Trewsday, ";
	if ( $weekday == 5 ) $shire_weekday = "Hevensday, ";
	if ( $weekday == 6 ) $shire_weekday = "Mersday, ";
	if ( $shire_julian == 182 or ( $shire_julian == 183 and $leap == 1 )) $shire_weekday = "";
	$shire_reckoning = '<li>'.$shire_weekday.$shire_date.'</li>';
	echo( $shire_reckoning );
	if ( $info = true )
	{
		if ( $shire_month == 0 and $shire_day == 1 ) echo('<li>In the Shire, today is the fifth day of the Yule Days.</li>');
		if ( $shire_month == 0 and $shire_day == 2 ) echo('<li>In the Shire, today is the sixth &mdash; and final &mdash; day of the Yule Day celebrations.</li>');
		if ( $shire_month == 0 and $shire_day == 2 ) echo('<li><a href="http://en.wikipedia.org/wiki/Festivus">A happy Festivus for the rest of us!</li>');
		if ( $shire_month == 0 and $shire_day == 4 ) echo('<li>Merry Christmas!</li>');
		if ( $shire_month == 0 and $shire_day == 8 ) echo('<li>On this day in 1419 SR, the Fellowship of the Ring reach Hollin.</li>');
		if ( $shire_month == 0 and $shire_day == 11 ) echo('<li>Happy New Year!</li>');
		if ( $shire_month == 0 and $shire_day == 11 ) echo('<li>On this day in 1419 SR, snow falls on Caradhras.</li>');
		if ( $shire_month == 0 and $shire_day == 12 ) echo('<li>On this day in 1419 SR, snow falls on Caradhras.</li>');
		if ( $shire_month == 0 and $shire_day == 13 ) echo('<li>On this day in 1419 SR, the Fellowship of the Ring is attacked by wolves in the early hours.  They reach the West-gate of Moria at nightfall.  Also, Gollum begins to trail the Ringbearer.</li>');
		if ( $shire_month == 0 and $shire_day == 14 ) echo('<li>On this day in 1419 SR, the Fellowship of the Ring pass the night in Hall Twenty-one of Moria.</li>');
		if ( $shire_month == 0 and $shire_day == 15 ) echo('<li>On this day in 1419 SR, the Fellowship of the Ring confront the Balrog of Morgoth on the Bridge of Khazad-d&ucirc;m.  Gandalf falls.  The remainder of the Fellowship reach Nimrodel at night.</li>');
		if ( $shire_month == 0 and $shire_day == 17 ) echo('<li>On this day in 1419 SR, the Fellowship of the Ring comes to Caras Galadhon at evening.</li>');
		if ( $shire_month == 0 and $shire_day == 17 ) echo('<li>Also, Catholics celebrate this day as the feast day of St. Cedd.</li>');
		if ( $shire_month == 0 and $shire_day == 23 ) echo('<li>On this day in 1419 SR, Gandalf pursues the Balrog to the peak of Zirakzigil.</li>');
		if ( $shire_month == 0 and $shire_day == 25 ) echo('<li>On this day in 1419 SR, Gandalf casts down the Balrog of Morgoth, and he passes away.  His body lies on the peak of Zirakzigil.</li>');
		if ( $shire_month == 1 and $shire_day == 14 ) echo('<li>On this day in 1419 SR, Frodo looks into the Mirror of Galadriel.</li>');
		if ( $shire_month == 1 and $shire_day == 14 ) echo('<li>Also on this day in 1419 SR, Gandalf returns to life, and lies in a trance.</li>');
		if ( $shire_month == 1 and $shire_day == 16 ) echo('<li>On this day in 1419 SR, Gollum observes the departure of the Fellowship from Lorien.</li>');
		if ( $shire_month == 1 and $shire_day == 17 ) echo('<li>On this day in 1419 SR, Gwaihir bears Gandalf to Lorien.</li>');
		if ( $shire_month == 1 and $shire_day == 23 ) echo('<li>On this day in 1419 SR, the boats of the Fellowship are attacked near Sarn Gebir.</li>');
		if ( $shire_month == 1 and $shire_day == 25 ) echo('<li>On this day in 1419 SR, the Fellowship passes the Argonath and camp at Parth Galen.</li>');
		if ( $shire_month == 1 and $shire_day == 25 ) echo('<li>Also on this day in 1419 SR, Th&eacute;odred son of Th&eacute;oden is slain at the First Battle of the Fords of Isen.</li>');
		if ( $shire_month == 1 and $shire_day == 26 ) echo('<li>On this day in 1419 SR, the Breaking of the Fellowship.  The death of Boromir; his horn is heard in Minas Tirith.  Meriadoc and Peregrin captured.  Frodo and Samwise enter the eastern Emyn Muil.  Aragorn sets out in pursuit of the Orcs at evening.  &Eacute;omer hears of the descent of the Orc-band from the Emyn Muil.</li>');
		if ( $shire_month == 1 and $shire_day == 28 ) echo('<li>On this day in 1419 SR, &Eacute;omer overtakes the Orcs just outside Fangorn Forest.</li>');
		if ( $shire_month == 1 and $shire_day == 29 ) echo('<li>On this day in 1419 SR, Meriadoc and Peregrin escape the Orcs and meet Treebeard.  The Rohirrim attack at sunrise and destroy the Orcs.</li>');
		if ( $shire_month == 1 and $shire_day == 29 ) echo('<li>Also on this day in 1419 SR, Frodo descends from the Emyn Muil and meets Gollum.  Also, Faramir sees the funeral boat of Boromir.</li>');
		if ( $shire_month == 1 and $shire_day == 30 ) echo('<li>On this day in 1419 SR, the Entmoot begins.  Also, returning to Edoras &Eacute;omer meets Aragorn.</li>');
		if ( $shire_month == 2 and $shire_day == 1 ) echo('<li>On this day in 1419 SR, Frodo begins the passage of the Dead Marshes.</li>');
		if ( $shire_month == 2 and $shire_day == 1 ) echo('<li>Also on this day in 1419 SR, Aragorn meets Gandalf the White, and they set out for Edoras.</li>');
		if ( $shire_month == 2 and $shire_day == 1 ) echo('<li>Also on this day in 1419 SR, Faramir leaves Minas Tirith on an errand to Ithilien.</li>');
		if ( $shire_month == 2 and $shire_day == 2 ) echo('<li>On this day in 1419 SR, Frodo comes to the end of the Dead Marshes.</li>');
		if ( $shire_month == 2 and $shire_day == 2 ) echo('<li>Also on this day in 1419 SR, Gandalf comes to Edoras and heals Th&eacute;oden.  Meanwhile, the Rohirrim ride west against Saruman, and Erkenbrand is defeated at the Second Battle of the Fords of Isen.</li>');
		if ( $shire_month == 2 and $shire_day == 2 ) echo('<li>Also on this day in 1419 SR, the Entmoot ends in the afternoon, and the Ents march on Isengard and reach it at night.</li>');
		if ( $shire_month == 2 and $shire_day == 5 ) echo('<li>On this day in 1419 SR, Th&eacute;oden reaches Isengard at noon and parleys with Saruman in Orthanc.  Gandalf sets out with Peregrin Took for Minas Tirith.</li>');
		if ( $shire_month == 2 and $shire_day == 5 ) echo('<li>Also on this day in 1419 SR, Winged Nazg&ucirc;l passes over the camp at Dol Baran.  Frodo hides in sight of the Morannon, and leaves at dusk.</li>');
		if ( $shire_month == 2 and $shire_day == 6 ) echo('<li>On this day in 1419 SR, Aragorn is overtaken by the Dunedain in the early hours.  Th&eacute;oden sets out from the Hornburg for Harrowdale, while Aragorn sets out later.</li>');
		if ( $shire_month == 2 and $shire_day == 7 ) echo('<li>On this day in 1419 SR, Frodo is taken by Faramir to Henneth Annun.  Also, Aragorn comes to Dunharrow at nightfall.</li>');
		if ( $shire_month == 2 and $shire_day == 8 ) echo('<li>On this day in 1419 SR, Aragorn takes the Paths of the Dead at daybreak; he reaches Erech at midnight.  Also, Frodo leaves Henneth Annun.</li>');
		if ( $shire_month == 2 and $shire_day == 9 ) echo('<li>On this day in 1419 SR, Gandalf and Peregrin Took reach Minas Tirith.</li>');
		if ( $shire_month == 2 and $shire_day == 9 ) echo('<li>Also on this day in 1419 SR, Faramir leaves Henneth Annun.</li>');
		if ( $shire_month == 2 and $shire_day == 9 ) echo('<li>Also on this day in 1419 SR, Aragorn sets up from Erech and comes to Calembel.  Also, at dusk Frodo reaches the Morgul-road.</li>');
		if ( $shire_month == 2 and $shire_day == 10 ) echo('<li>On this day in 1419 SR, The Dawnless Day.  The Muster of Rohan &mdash; the Rohirrim ride from Harrowdale.  Faramir is rescued by Gandalf outside the gates of Minas Tirith.  Aragorn crosses Ringlo.</li>');
		if ( $shire_month == 2 and $shire_day == 10 ) echo('<li>Also on this day in 1419 SR, An army from the Morannon takes Cair Andros and passes into Anorien.  Frodo passes the cross-roads and sees the Morgul-host set forth.</li>');
		if ( $shire_month == 2 and $shire_day == 11 ) echo('<li>On this day in 1419 SR, Gollum visits Shelob, but seeing Frodo asleep nearly repents.  Denethor sends Faramir to Osgiliath.  Aragorn reaches Linhir and crosses into Lebennin.  East Rohan is invaded from the north.</li>');
		if ( $shire_month == 2 and $shire_day == 12 ) echo('<li>On this day in 1419 SR, Gollum leads Frodo into Shelob\'s lair.  Faramir retreats to the Causeway Forts.  Th&eacute;oden camps under Minrimmon.  Aragorn drives the enemy toward Pelargir.  The Ents defeat the invaders of Rohan.</li>');
		if ( $shire_month == 2 and $shire_day == 13 ) echo('<li>On this day in 1419 SR, Frodo is captured by the Orcs of Cirith Ungol.  The Fields of Pelennor are overrun.  Faramir is wounded.  Aragorn reaches Pelargir and captures the fleet.  Th&eacute;oden reaches Druadan Forest.</li>');
		if ( $shire_month == 2 and $shire_day == 14 ) echo('<li>On this day in 1419 SR, Samwise Gamgee finds Frodo in the Tower of Cirith Ungol.  Minas Tirith is besieged.  The Rohirrim lead by the Wild Men come to the Grey Wood.</li>');
		if ( $shire_month == 2 and $shire_day == 15 ) echo('<li>On this day in 1419 SR, the Witch-King of Angmar breaks the Gates of Minas Tirith in the early hours of the morning.  Denethor burns himself on a pyre.  The horns of the Rohirrim are heard at cockcrow.  The Battle of Pelennor Fields.  Th&eacute;oden is slain.  Aragorn raises the standard of Arwen.</li>');
		if ( $shire_month == 2 and $shire_day ==15 ) echo('<li>Also on this day in 1419 SR, Frodo and Samwise escape Cirith Ungol and begin their journey north along the Morgai.</li>');
		if ( $shire_month == 2 and $shire_day == 16 ) echo('<li>On this day in 1419 SR, Frodo from the Morgai looks out over the Orc camp to Mount Doom.</li>');
		if ( $shire_month == 2 and $shire_day == 17 ) echo('<li>On this day in 1419 SR, Shagrat brings Frodo\'s cloak, mail-shirt, and sword to Barad-D&ucirc;r.</li>');
		if ( $shire_month == 2 and $shire_day == 18 ) echo('<li>On this day in 1419 SR, the Host of the West marches from Minas Tirith.</li>');
		if ( $shire_month == 2 and $shire_day == 18 ) echo('<li>Also on this day in 1419 SR, Frodo comes in sight of the Isenmouthe.  He and Samwise Gamgee are overtaken by Orcs on the road from Durthang to Udun.</li>');
		if ( $shire_month == 2 and $shire_day == 19 ) echo('<li>On this day in 1419 SR, the Host of the West comes to Morgul-vale.  Also, Frodo and Samwise escape the Orcs and begin their journey along the road to Barad-d&ucirc;r.</li>');
		if ( $shire_month == 2 and $shire_day == 22 ) echo('<li>On this day in 1419 SR, Frodo and Samwise leave the road and turn south toward Mount Doom.</li>');
		if ( $shire_month == 2 and $shire_day == 23 ) echo('<li>On this day in 1419 SR, the Host of the West passes out of Ithilien.');
		if ( $shire_month == 2 and $shire_day == 23 ) echo('<li>Also on this day in 1419 SR, Frodo and Samwise cast away their arms and gear.</li>');
		if ( $shire_month == 2 and $shire_day == 24 ) echo('<li>On this day in 1419 SR, Frodo and Samwise make their last journey to the feet of Mount Doom.</li>');
		if ( $shire_month == 2 and $shire_day == 24 ) echo('<li>Also on this day in 1419 SR, the Host of the West camps in the Desolation of the Morannon.</li>');
		if ( $shire_month == 2 and $shire_day == 25 ) echo('<li>On this day in 1419 SR, the Host of the West is surrounded by the forces of Mordor on the Slag-hills.</li>');
		if ( $shire_month == 2 and $shire_day == 25 ) echo('<li>Also on this day in 1419 SR, Frodo and Samwise reach the Sammath Naur.  Gollum seizes the Ring and falls into the Cracks of Doom.</li>');
		if ( $shire_month == 2 and $shire_day == 25 ) echo('<li>On this day in 1419 SR, the Downfall of Barad-d&ucirc;r and the passing of Sauron.</li>');
		if ( $shire_month == 2 and $shire_day == 25 ) echo('<li>On this day in 1421 SR, the birth of Elanor the Fair, daughter of Samwise Gamgee.  On this day the Fourth Age began in the reckoning of Gondor.</li>');
		if ( $shire_month == 3 and $shire_day == 4 or ( $shire_day == 3 and $leap == 1 ) ) echo('<li><a target="_blank" href="http://www.tolkiensociety.org/ed/tolkienreadingday.html">Tolkien Reading Day!</li>');
		if ( $shire_month == 3 and $shire_day == 8 ) echo('<li>On this day in 1419 SR, the Ring-bearers are honored on the Field of Cormallen.</li>');
		if ( $shire_month == 3 and $shire_day == 12 ) echo('<li>On this day in 1418 SR, Gandalf reaches Hobbiton.</li>');
		if ( $shire_month == 3 and ( $shire_day == 16 or ( $shire_day == 15 and $leap == 1 ))) echo('<li><a target="_blank" href="http://www.tartanday.org/">Tartan Day!</li>');
		if ( $shire_month == 4 and $shire_day == 1 ) echo('<li>On this day in 1419 SR, the crowning of King Elessar.</li>');
		if ( $shire_month == 4 and $shire_day == 1 ) echo('<li>On this day in 1420 SR, Samwise Gamgee marries Rose Cotton.</li>');
		if ( $shire_month == 5 and $shire_day == 20 ) echo('<li>On this day in 1418 SR, Sauron\'s forces attack Osgiliath.</li>');
		if ( $shire_month == 6 and $shire_day == 2 ) echo('<li>On this day in 1973 CE, <a href="http://www.allyngibson.com">Allyn Gibson</a> was born in Baltimore.</li>');
		if ( $shire_month == 6 and $shire_day == 4 ) echo('<li>On this day in 1418 SR, Boromir sets out from Minas Tirith.</li>');
		if ( $shire_month == 6 and $shire_day == 10 ) echo('<li>On this day in 1418 SR, Gandalf is imprisoned in Orthanc.</li>');
		if ( $shire_month == 6 and $shire_day == 19 ) echo('<li>On this day in 1419 SR, the funeral escort of King Th&eacute;oden sets out from Minas Tirith.</li>');
		if ( $shire_month == 6 and $shire_day == 25 ) echo('<li>On this day in 1419 SR, King Elessar finds the sapling of the White Tree.</li>');
		if ( $shire_month == 7 and $shire_day == 7 ) echo('<li>On this day in 1419 SR, the funeral escort of King Th&eacute;oden comes to Edoras.</li>');
		if ( $shire_month == 7 and $shire_day == 10 ) echo('<li>On this day in 1419 SR, the funeral of King Th&eacute;oden.</li>');
		if ( $shire_month == 8 and $shire_day == 18 ) echo('<li>On this day in 1418 SR, Gandalf escapes from Orthanc in the early hours.  Also, the Black Riders cross the Fords of Isen.</li>');
		if ( $shire_month == 8 and $shire_day == 19 ) echo('<li>On this day in 1418 SR, Gandalf comes to Edoras as a beggar, and is refused admittance.</li>');
		if ( $shire_month == 8 and $shire_day == 20 ) echo('<li>On this day in 1418 SR, Gandalf gains entrance to Edoras.  Th&eacute;oden commands him to go: \'Take any horse, only be gone ere tomorrow is old!\'</li>');
		if ( $shire_month == 8 and $shire_day == 21 ) echo('<li>On this day in 1418 SR, Gandalf meets Shadowfax, but the horse will not allow him to come near.  He follows Shadowfax far over the fields.</li>');
		if ( $shire_month == 8 and $shire_day == 22 ) echo('<li>On this day in 1401 SR, Bilbo holds his Long-Expected Party and vanishes from Hobbiton.</li>');
		if ( $shire_month == 8 and $shire_day == 22 ) echo('<li>On this day in 1418 SR, the Black Riders reach Sarn Ford at evening; they drive off the guard of Rangers.  Gandalf overtakes Shadowfax.</li>');
		if ( $shire_month == 8 and $shire_day == 21 ) echo('<li>On this day in 1421 SR, Frodo and Samwise set out from Hobbiton.</li>');
		if ( $shire_month == 8 and $shire_day == 22 ) echo('<li>On this day in 1421 SR, Frodo and Samwise meet the Last Riding of the Keepers of the Rings in the Woody End.</li>');
		if ( $shire_month == 8 and $shire_day == 22 ) echo('<li>On this day in 1482 SR, Master Samwise Gamgee rides out from Bag End.  He comes to the Tower Hills, and is last seen by Elanor, to whom he gives the Red Book afterwards kept by the Fairbairns.  Among them the tradition is handed down from Elanor that Samwise passed the Towers, and went to the Grey Havens, and passed over the Sea, last of the Ring-Bearers.</li>');
		if ( $shire_month == 8 and $shire_day == 23 ) echo('<li>On this day in 1418 SR, four Black Riders enter the Shire before dawn.  The others pursue the Rangers eastward, and they return to watch the Greenway.  A Black Rider comes to Hobbiton at nightfall</li>');
		if ( $shire_month == 8 and $shire_day == 23 ) echo('<li>Also on this day in 1418 SR, Frodo leaves Bag End.</li>');
		if ( $shire_month == 8 and $shire_day == 23 ) echo('<li>Also on this day in 1418 SR, having tamed Shadowfax Gandalf rides from Rohan.</li>');
		if ( $shire_month == 8 and $shire_day == 24 ) echo('<li>On this day in 1418 SR, Gandalf crosses the Isen.</li>');
		if ( $shire_month == 8 and $shire_day == 26 ) echo('<li>On this day in 1418 SR, Frodo reaches the Old Forest and comes to Tom Bombadil.</li>');
		if ( $shire_month == 8 and $shire_day == 27 ) echo('<li>On this day in 1418 SR, Gandalf crosses Greyflood, while the Hobbits spend a second night with Tom Bombadil.</li>');
		if ( $shire_month == 8 and $shire_day == 28 ) echo('<li>On this day in 1418 SR, the Hobbits are captured by a Barrow-wight.  Gandalf reaches Sarn Ford.</li>');
		if ( $shire_month == 8 and $shire_day == 29 ) echo('<li>On this day in 1418 SR, Frodo reaches Bree at night.  Gandalf visits with Gaffer Gamgee.');
		if ( $shire_month == 8 and $shire_day == 29 ) echo('<li>On this day in 1421 SR, Frodo and Samwise come to the Grey Havens.  Frodo and Bilbo depart over the Sea with the Three Keepers.  The end of the Third Age of Middle-Earth.</li>');
		if ( $shire_month == 8 and $shire_day == 30 ) echo('<li>On this day in 1418 SR, the Black Riders raid Crickhollow and the Inn at Bree in the early hours.  Frodo leaves Bree.  Gandalf comes to Crickhollow, and reaches Bree at night.');
		if ( $shire_month == 9 and $shire_day == 1 ) echo('<li>On this day in 1418 SR, Gandalf leaves Bree.</li>');
		if ( $shire_month == 9 and $shire_day == 3 ) echo('<li>On this day in 1418 SR, Gandalf is attacked at night on Weathertop.</li>');
		if ( $shire_month == 9 and $shire_day == 6 ) echo('<li>On this day in 1418 SR, the camp under Weathertop is attacked by the Black Riders at night.  Frodo is wounded by the Morgul blade.</li>');
		if ( $shire_month == 9 and $shire_day == 6 ) echo('<li>On this day in 1421 SR, Samwise returns to Bag End.</li>');
		if ( $shire_month == 9 and $shire_day == 9 ) echo('<li>On this day in 1418 SR, Glorfindel leaves Rivendell.</li>');
		if ( $shire_month == 9 and $shire_day == 11 ) echo('<li>On this day in 1418 SR, Glorfindel drives the Black Riders off the Bridge of Mitheithel.</li>');
		if ( $shire_month == 9 and $shire_day == 13 ) echo('<li>On this day in 1418 SR, Frodo cross the Bridge of Mitheithel.</li>');
		if ( $shire_month == 9 and $shire_day == 18 ) echo('<li>On this day in 1418 SR, Glorfindel finds Frodo at dusk.  Also, Gandalf reaches Rivendell.</li>');
		if ( $shire_month == 9 and $shire_day == 20 ) echo('<li>On this day in 1418 SR, Frodo escapes the Black Riders at the Ford of Bruinen.</li>');
		if ( $shire_month == 9 and $shire_day == 24 ) echo('<li>On this day in 1418 SR, Frodo recovers and wakes.  Also, Boromir arrives in Rivendell at night.</li>');
		if ( $shire_month == 9 and $shire_day == 25 ) echo('<li>On this day in 1418 SR, the Council of Elrond convenes.</li>');
		if ( $shire_month == 10 and $shire_day == 3 ) echo('<li>On this day in 1419 SR, the Battle of Bywater, and the Passing of Saruman.  The end of the War of the Ring.</li>');
		if ( $shire_month == 11 and $shire_day == 25 ) echo('<li>On this day in 1418 SR, the Fellowship of the Ring leaves Rivendell at dusk.</li>');
		if ( $shire_month == 11 and $shire_day == 29 ) echo('<li>In the Shire, today is the first day of the Yule Days.</li>');
		if ( $shire_month == 11 and $shire_day == 30 ) echo('<li>In the Shire, today is the second day of the Yule Days.</li>');
		if ( $shire_month == 12 and $shire_day == 1 ) echo('<li>In the Shire, today is the third day of the Yule Days.</li>');
		if ( $shire_month == 12 and $shire_day == 1 ) echo('<li>In the Shire, today is also the last day of the year.</li>');
		if ( $shire_month == 12 and $shire_day == 2 ) echo('<li>In the Shire, today is the fourth day of the Yule Days.</li>');
		if ( $shire_month == 12 and $shire_day == 2 ) echo('<li>In the Shire, today is also the first day of the new year.</li>');
		if ( $shire_month == 14 ) echo('<li>On this day in 1419 SR, the wedding of King Elessar and Arwen.</li>');
		if ( $shire_month == 14 ) echo('<li>On this day in 1420 SR, Frodo resigns the office of Mayor, and Will Whitfoot is restored.</li>');
		if ( $shire_month == 14 ) echo('<li>On this day in 1482 SR, the death of Mistress Rose, the wife of Master Samwise Gamgee.</li>');
	}
}

function widget_shire_init() {

	if ( !function_exists('register_sidebar_widget') )
		return;
		
	function widget_shire($args) {
		    extract($args);

		echo $before_widget;
		echo( $before_title . 'Shire Reckoning' . $after_title );
		echo('<ul>');
		shire_reckoning2();
		echo('</ul>');
		echo( $after_widget );
} 
	
	register_sidebar_widget(array('Shire Reckoning', 'widgets'), 'widget_shire');
}

function wp_dashboard_shire() {
	echo('<ul>');
	shire_reckoning2();
	echo('</ul>');
}

function shire_register_dashboard_widget() {
	wp_add_dashboard_widget( 'dashboard_shire', __( 'Shire Reckoning' ), 'wp_dashboard_shire' );
}

add_action('widgets_init', 'widget_shire_init');
add_action('wp_dashboard_setup', 'shire_register_dashboard_widget');

?>