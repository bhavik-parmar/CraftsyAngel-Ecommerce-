<?php
session_start();
require_once('contctn.php');
date_default_timezone_set('Asia/Calcutta');
$user_agent = $_SERVER['HTTP_USER_AGENT'];
function getOS() {
    global $user_agent;
    $os_platform    =   "Unknown OS Platform";
    $os_array       =   array(
                            '/windows nt 10/i'      =>  'Windows 10',
                            '/windows nt 6.3/i'     =>  'Windows 8.1',
                            '/windows nt 6.2/i'     =>  'Windows 8',
                            '/windows nt 6.1/i'     =>  'Windows 7',
                            '/windows nt 6.0/i'     =>  'Windows Vista',
                            '/windows nt 5.2/i'     =>  'Windows Server 2003/XP x64',
                            '/windows nt 5.1/i'     =>  'Windows XP',
                            '/windows xp/i'         =>  'Windows XP',
                            '/windows nt 5.0/i'     =>  'Windows 2000',
                            '/windows me/i'         =>  'Windows ME',
                            '/win98/i'              =>  'Windows 98',
                            '/win95/i'              =>  'Windows 95',
                            '/win16/i'              =>  'Windows 3.11',
                            '/macintosh|mac os x/i' =>  'Mac OS X',
                            '/mac_powerpc/i'        =>  'Mac OS 9',
                            '/linux/i'              =>  'Linux',
                            '/ubuntu/i'             =>  'Ubuntu',
                            '/iphone/i'             =>  'iPhone',
                            '/ipod/i'               =>  'iPod',
                            '/ipad/i'               =>  'iPad',
                            '/android/i'            =>  'Android',
                            '/blackberry/i'         =>  'BlackBerry',
                            '/webos/i'              =>  'Mobile'
                        );
    foreach ($os_array as $regex => $value) { 
        if (preg_match($regex, $user_agent)) {
            $os_platform    =   $value;
        }
    }   
    return $os_platform;
}
function getBrowser() {
    global $user_agent;
    $browser        =   "Unknown Browser";
    $browser_array  =   array(
                            '/msie/i'       =>  'Internet Explorer',
                            '/firefox/i'    =>  'Firefox',
                            '/safari/i'     =>  'Safari',
                            '/chrome/i'     =>  'Chrome',
                            '/edge/i'       =>  'Edge',
                            '/opera/i'      =>  'Opera',
                            '/netscape/i'   =>  'Netscape',
                            '/maxthon/i'    =>  'Maxthon',
                            '/konqueror/i'  =>  'Konqueror',
                            '/mobile/i'     =>  'Handheld Browser'
                        );
    foreach ($browser_array as $regex => $value) { 
        if (preg_match($regex, $user_agent)) {
            $browser    =   $value;
        }
    }
    return $browser;
}
$user_os        =   getOS(); 
$user_browser   =   getBrowser();
$ip=$_SERVER['REMOTE_ADDR'];

$host1=$_SERVER['SERVER_NAME'];
$host = gethostbyaddr($_SERVER['REMOTE_ADDR']); // gets the full hostname
$hostNames = explode(".", $host);      // explodes into parts divided by DOT
$isp=$hostNames[count($hostNames)-2];
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, "http://api.ipinfodb.com/v3/ip-city/?key=8bbba7193df882a43a7bb7d8fcf65348d707cf0017028f2c9fe71f4067298ee0&ip=$ip&format=json");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);
$result = curl_exec($curl);
curl_close($curl);
$ip1=json_decode($result);
$p=get_object_vars($ip1);
$to="darshan@poojainfotech.in";
		$from='info@kara-tz.net';
		$sub='KaraPower - Login Tracking Details';
		$headers="From: KaraPower Login Tracking $from\r\n" .
			   'X-Mailer: PHP/' . phpversion() . "\r\n" .
			   "MIME-Version: 1.0\r\n" .
			   "Content-Type: text/html; charset=utf-8\r\n" .
			   "Content-Transfer-Encoding: 8bit\r\n\r\n";
		$mess="<!DOCTYPE html PUBLIC '-//W3C//DTD XHTML 1.0 Transitional//EN' 'http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd'>
<html xmlns='http://www.w3.org/1999/xhtml'>
<head>
<meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
<title>Login Tracking</title>
<style type='text/css'>
<!--
body {
	padding:0;
	margin:0;
}
.bordbottom1 {
	font:normal 12px Arial, Helvetica, sans-serif;
	color:#000000;
	text-decoration:none;
	border-bottom:#CCCCCC solid 1px;
}
.content {
	font:normal 13px Arial, Helvetica, sans-serif;
	color:#000000;
	text-decoration:none;
}
.submit {
	font:bold 11px Arial, Helvetica, sans-serif;
	color:#FFF;
	padding:3px 10px 3px 10px;
	background-color:#347754;
	border-style:none;
	text-transform:uppercase;
}
-->
</style></head>
<body bgcolor='#F0F4FB'>
<table width='800' border='0' align='center' cellpadding='3' cellspacing='2' bordercolor='#347754' bgcolor='#347754'>
  <tr>
    <td bgcolor='#FFFFFF' style='padding:10px;'><table width='100%' border='0' cellspacing='0' cellpadding='0'>
      <tr>
        <td style='padding:10px;' bgcolor='#347754'><table width='100%' border='0' cellspacing='0' cellpadding='0'>
          <tr>
            <td align='left'><p style='margin: 0;color: #FFFFFF;'><strong>Exclusive Distributors of Hikoki Power Tools in Tanzania</strong></p><img src='https://karapowertz.com/assets/img/logo/logo-white.png' /></td>
            <td width='361' align='right' valign='top'>&nbsp;</td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td align='center' valign='top' style='padding-bottom:10px;'><table width='100%' border='0' cellspacing='0' cellpadding='0'>
          <tr>
            <td><table width='100%' border='0' cellspacing='0' cellpadding='0'>
              <tr>
                <td height='30' class='submit' style='font:bold 11px Arial, Helvetica, sans-serif; color:#FFF; font-size:16px;	padding:3px 10px 3px 10px; background-color:#347754; border-style:none;text-transform:uppercase;' align='left'>KaraPower - Login Tracking Details</td>
              </tr>
            </table></td>
          </tr>
          <tr>
            <td style='padding-top:10px;'><table width='100%' border='0' cellspacing='0' cellpadding='0'>
              <tr>
                <td><table width='100%' border='0' cellspacing='0' cellpadding='0'>
                  <tr>
                    <td align='left' valign='top' ><table width='100%' border='0' cellpadding='2' cellspacing='2'>
                      <tr>
                        <td colspan='3' style='line-height:2px;'>&nbsp;</td>
                        </tr>
                      <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp;Username</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>$_SESSION[login]</td>
                      </tr>
                      
                      <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp;Date &amp; Time</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>".date("F j, Y, g:i a")."</td>
                      </tr>
                      <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp;IP Details</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>$_SERVER[REMOTE_ADDR]</td>
                      </tr>
					  <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp;Operating System</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>$user_os</td>
                      </tr>
					  <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp;Browser</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>$user_browser</td>
                      </tr>
					  <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp;This host IP is from ISP:</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>$isp</td>
                      </tr>
					  <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp;Country Code</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>$p[countryCode]</td>
                      </tr>
					  <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp;Country Flag</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><img src='http://www.geognos.com/api/en/countries/flag/$p[countryCode].png' width='50'/></td>
                      </tr>
                      <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp;Country Name</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>$p[countryName]</td>
                      </tr>
                      <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp;Region Name</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>$p[regionName]</td>
                      </tr>
                      <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp; City Name</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>$p[cityName]</td>
                      </tr>
                      <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp;Zip Code</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>$p[zipCode]</td>
                      </tr>
                      <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp; Latitude</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>$p[latitude]</td>
                      </tr>
                      <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp; Longitude</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>$p[longitude]</td>
                      </tr>
                      <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'><strong>&bull;&nbsp;&nbsp;Time Zone</strong></td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>:</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>$p[timeZone]</td>
                      </tr>
                      <tr>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>&nbsp;</td>
                        <td align='center' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>&nbsp;</td>
                        <td align='left' bgcolor='#FFFFFF' class='bordbottom1' style='font:normal 12px Arial, Helvetica, sans-serif;	color:#000000; text-decoration:none; border-bottom:#CCCCCC solid 1px;'>&nbsp;</td>
                      </tr>
                    </table></td>
                    </tr>
                </table></td>
              </tr>
            </table></td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td align='center' valign='top' bgcolor='#BACFEB'><table width='100%' border='0' cellpadding='0' cellspacing='0'>
            <tr>
              <td height='20' align='center' valign='middle' class='content' style='font-size:15px;'><strong>Recently above IP Address is login at admin section of your website.</strong></td>
            </tr>
        </table></td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
</html>
</body>
</html>";
			if(mail($to,$sub,$mess,$headers))
			{
				echo 'done <br />';
				
			}
	//END NEW EMAIL CODE ?>