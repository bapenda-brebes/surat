// JavaScript Document
var xmlHttp
function checkAllAksesBerkala(cekall,kode_user,name){
	//alert("masuk")
  var checkboxes = document.getElementsByName(name);
  var n=checkboxes.length;
  for (var i = 0; i<n; i++) {
	checkboxes[i].checked = cekall.checked;
	if (checkboxes[i].checked) {
	  value=1
	} else {
	  value=0
	}
  }
	xmlHttp=GetXmlHttpObject()
    if (xmlHttp==null) {
            alert("Browser tidak suport HTTP request")
    }
    var url="fetcher.php"
    url=url+"?cmd=akses_berkala_cek_all"
    url=url+"&kode_user="+kode_user
	url=url+"&name="+name
	url=url+"&value="+value
    xmlHttp.onreadystatechange=stateAksesAllBerkala
    xmlHttp.open("GET",url,true)
    xmlHttp.send(null)
    function stateAksesAllBerkala() {
        if (xmlHttp.readyState==4 || xmlHttp.readyState=="complete") {
            document.getElementById("div_akses_berkala").innerHTML=xmlHttp.responseText
        }
    }
}
function tambahAksesBerkala(kode_user, kd, kolok, name, akses){
	var value
	if (akses.checked) {
		value=1
	} else {
		value=0
	}
	xmlHttp=GetXmlHttpObject()
    if (xmlHttp==null) {
            alert("Browser tidak suport HTTP request")
    }
    var url="fetcher.php"
    url=url+"?cmd=akses_berkala"
    url=url+"&kode_user="+kode_user
    url=url+"&kd="+kd
	url=url+"&kolok="+kolok
	url=url+"&name="+name
	url=url+"&value="+value
    xmlHttp.onreadystatechange=stateAksesBerkala
    xmlHttp.open("GET",url,true)
    xmlHttp.send(null)
    function stateAksesBerkala() {
        if (xmlHttp.readyState==4 || xmlHttp.readyState=="complete") {
            document.getElementById("div_akses_berkala").innerHTML=xmlHttp.responseText
        }
    }
}
function clik(klik) {
	radio=klik
}
function GetXmlHttpObject()
{
var xamlHttp=null;
try
	{
	// ngecek buat browser firefox, opera 8.0+, safari
	xmlHttp=new XMLHttpRequest();
	}
	catch (e)
		{
		// browser Internet Explorer
		try
			{
			// IE 6.0+
			xmlHttp=new ActiveXObject("Msxml2.XMLHTTP");
			}
			catch (e)
				{
				// IE 5.0
				xmlHttp=new ActiveXObject("Microsoft.XMLHTTP");
				}
		}			
return xmlHttp;
}