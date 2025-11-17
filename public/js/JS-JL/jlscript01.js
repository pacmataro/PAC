
/* SCRIPT PARA FONDO DE PANLLA
 * ================
 */

function startTime() {

      // Get the browser window size
      var windowWidth = window.innerWidth;
      var windowHeight = window.innerHeight;

      // Get the size of the entire webpage 
      // Necesito saber el tamaño de la ventana
      const pageWidth  = document.documentElement.scrollWidth;
      const pageHeight = document.documentElement.scrollHeight;

      var z = document.getElementById("page");
      z= "width:" + pageWidth + ", height: " + pageHeight + ".";
      document.getElementById('page2').innerHTML= z;

    if (pageWidth >1400) {

      today=new Date();
      h=today.getHours();
      m=today.getMinutes();
      s=today.getSeconds();

      m=checkTime(m);
      s=checkTime(s);
      
      // options para rellenar los espacios a la izquierda con 0
      var options = {
        style: "decimal",
        useGrouping: false,
        minimumIntegerDigits: 2,
        minimumFractionDigits: 0
      };
      
      h= (h).toLocaleString("es-ES", options);
      m= (m).toLocaleString("es-ES", options);
      s= (s).toLocaleString("es-ES", options);

      document.getElementById('reloj').innerHTML=h+':'+m+':'+s;
      
      t=setTimeout('startTime()',500);

      // diasemana
      var d = new Date();
      var semana = ["domingo","lunes","martes","miércoles","jueves","viernes","sábado"]
      
      document.getElementById('diacurso').innerHTML= semana[d.getDay()];
      
      // MES
      var mensual = ["ene","feb","mar","abr","may","jun",
                    "jul", "ago", "sep", "oct", "nov","dic"]

      document.getElementById('mescurso').innerHTML= mensual[d.getMonth()];

      // AÑO
      // paso el año a 2 digitos
      var ano = d.getFullYear();
      var final = " &nbsp;" + "'" + ano.toString().substring(2);
      document.getElementById('anocurso').innerHTML= final;

    } else {
          
          /* 
          mensual = "";
          document.getElementById('mescurso').innerHTML= mensual;
          
          final = "";
          document.getElementById('anocurso').innerHTML= final;
           */

          /*                 if (controlReload == "0" || controlReload == ""){
            location.reload();  
            controlReload = "1";
          } */

      }

  }
    
  function checkTime(i) {
    if (i<10) {i=>0 + i;}return i;
  }
 
  // Cuando inicia la ventana miro la hora y datos para el fondo pantalla
  window.onload=function(){
    startTime();
  }

    // Escucho el cambio de tamaño para sacar o no, el fondo de pantalla
  window.addEventListener("resize", function(){
    location.reload();
  //console.log('La pantalla ha cambiado de tamaño');
  });
