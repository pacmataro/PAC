
/* ================
 * SCRIPT PARA FONDO DE PANLLA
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
      var numSemana = d.getDate();
      
      var semana = ["domingo","lunes","martes","miércoles","jueves","viernes","sábado"]
      var diaSemana = semana[d.getDay()].toString().substring(0,3);
      
      document.getElementById('diacurso').innerHTML= diaSemana + " " + numSemana;
      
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


  //    fin fondo de pantalla





  //  -- PAISES

    const select = document.getElementById('afiPais');
    const NomPais = [ '','AFGANISTÁN',
                      'ALBANIA', 'ALEMANIA', 'ANDORRA', 'ANGOLA', 'ANTIGUA Y BARBUDA',
                      'ARABIA SAUDITA', 'ARGELIA', 'ARGENTINA', 'ARMENIA', 'AUSTRALIA',
                      'AUSTRIA', 'AZERBAIYÁN', 'BAHAMAS', 'BANGLADÉS', 'BARBADOS', 'BARÉIN',
                      'BÉLGICA', 'BELICE', 'BENÍN', 'BIELORRUSIA', 'BIRMANIA', 'BOLIVIA',
                      'BOSNIA Y HERZEGOVINA', 'BOTSUANA', 'BRASIL', 'BRUNÉI', 'BULGARIA',
                      'BURKINA FASO', 'BURUNDI', 'BUTÁN', 'CABO VERDE', 'CAMBOYA', 'CAMERÚN',
                      'CANADÁ', 'CATAR', 'CHAD', 'CHILE', 'CHINA', 'CHIPRE', 'CIUDAD DEL VATICANO',
                      'COLOMBIA', 'COMORAS', 'COREA DEL NORTE', 'COREA DEL SUR', 'COSTA DE MARFIL',
                      'COSTA RICA', 'CROACIA', 'CUBA', 'DINAMARCA', 'DOMINICA', 'ECUADOR', 'EGIPTO',
                      'EL SALVADOR', 'EMIRATOS ÁRABES UNIDOS', 'ERITREA', 'ESLOVAQUIA', 'ESLOVENIA',
                      'ESPAÑA', 'ESTADOS UNIDOS', 'ESTONIA', 'ETIOPÍA', 'FILIPINAS', 'FINLANDIA',
                      'FIYI', 'FRANCIA', 'GABÓN', 'GAMBIA', 'GEORGIA', 'GHANA', 'GRANADA', 'GRECIA',
                      'GUATEMALA', 'GUYANA', 'GUINEA', 'GUINEA ECUATORIAL', 'GUINEA-BISÁU', 'HAITÍ',
                      'HONDURAS', 'HUNGRÍA','INDIA',
                      'INDONESIA', 'IRAK', 'IRÁN', 'IRLANDA',
                      'ISLANDIA', 'ISLAS MARSHALL', 'ISLAS SALOMÓN',
                      'ISRAEL', 'ITALIA', 'JAMAICA',
                      'JAPÓN',                               'JORDANIA',
                      'KAZAJISTÁN',
                      'KENIA',
                      'KIRGUISTÁN',
                      'KIRIBATI',
                      'KUWAIT',
                      'LAOS',
                      'LESOTO',
                      'LETONIA',
                      'LÍBANO',
                      'LIBERIA',
                      'LIBIA',
                      'LIECHTENSTEIN',
                      'LITUANIA',
                      'LUXEMBURGO',
                      'MADAGASCAR',
                      'MALASIA',
                      'MALAUI',
                      'MALDIVAS',
                      'MALÍ',
                      'MALTA',
                      'MARRUECOS',
                      'MAURICIO',
                      'MAURITANIA',
                      'MÉXICO',
                      'MICRONESIA',
                      'MOLDAVIA',
                      'MÓNACO',
                      'MONGOLIA',
                      'MONTENEGRO',
                      'MOZAMBIQUE',
                      'NAMIBIA',
                      'NAURU',
                      'NEPAL',
                      'NICARAGUA',
                      'NÍGER',
                      'NIGERIA',
                      'NORUEGA',
                      'NUEVA ZELANDA',
                      'OMÁN',
                      'PAÍSES BAJOS',
                      'PAKISTÁN',
                      'PALAOS',
                      'PANAMÁ',
                      'PAPÚA NUEVA GUINEA',
                      'PARAGUAY',
                      'PERÚ',
                      'POLONIA',
                      'PORTUGAL',
                      'REINO UNIDO',
                      'REPÚBLICA CENTROAFRICANA',
                      'REPÚBLICA CHECA',
                      'REPÚBLICA DE MACEDONIA',
                      'REPÚBLICA DEL CONGO',
                      'REPÚBLICA DEMOCRÁTICA DEL CONGO',
                      'REPÚBLICA DOMINICANA',
                      'REPÚBLICA SUDAFRICANA',
                      'RUANDA',
                      'RUMANÍA',
                      'RUSIA',
                      'SAMOA',
                      'SAN CRISTÓBAL Y NIEVES',
                      'SAN MARINO',
                      'SAN VICENTE Y LAS GRANADINAS',
                      'SANTA LUCÍA',
                      'SANTO TOMÉ Y PRÍNCIPE',
                      'SENEGAL',
                      'SERBIA',
                      'SEYCHELLES',
                      'SIERRA LEONA',
                      'SINGAPUR',
                      'SIRIA',
                      'SOMALIA',
                      'SRI LANKA',
                      'SUAZILANDIA',
                      'SUDÁN',
                      'SUDÁN DEL SUR',
                      'SUECIA',
                      'SUIZA',
                      'SURINAM',
                      'TAILANDIA',
                      'TANZANIA',
                      'TAYIKISTÁN',
                      'TIMOR ORIENTAL',
                      'TOGO',
                      'TONGA',
                      'TRINIDAD Y TOBAGO',
                      'TÚNEZ',
                      'TURKMENISTÁN',
                      'TURQUÍA',
                      'TUVALU',
                      'UCRANIA',
                      'UGANDA',
                      'URUGUAY',
                      'UZBEKISTÁN',
                      'VANUATU',
                      'VENEZUELA',
                      'VIETNAM',
                      'YEMEN',
                      'YIBUTI',
                      'ZAMBIA',
                      'ZIMBABUE'];

    for (let i = 0; i <= (NomPais.length)-1 ; i += 1) {
        select.innerHTML += `<option value="${NomPais[i]}">${NomPais[i]}</option>`;
    }

  // -- FIN PAISES-->






  // -- MUNICIPIOS -->

  const selectPob = document.getElementById('pob');
  const NomPoblacion = ['ABRERA', 'AGUILAR DE SEGARRA', 'AIGUAFREDA', 'ALELLA',
        'ALPENS', 'ARENYS DE MAR', 'ARENYS DE MUNT', 'ARGENÇOLA',
        'ARGENTONA', 'ARTÉS', 'AVIÀ', 'AVINYÓ', 'AVINYONET DEL PENEDÈS',
        'BADALONA', 'BADIA DEL VALLÈS', 'BAGÀ', 'BALAGUER',
        'BALENYÀ', 'BALSARENY', 'BARBERÀ DEL VALLÈS', 'BARCELONA',
        'BEGUES', 'BELLPRAT', 'BERGA', 'BIGUES I RIELLS', 'BORREDÀ',
        'CABRERA D ANOIA', 'CABRERA DE MAR', 'CABRILS', 'CALAF',
        'CALDERS', 'CALDES DE MONTBUI', 'CALDES D ESTRAC', 'CALELLA',
        'CALLDETENES', 'CALLÚS', 'CALONGE DE SEGARRA', 'CAMPINS', 'CANET DE MAR',
        'CANOVELLES', 'CÀNOVES I SAMALÚS', 'CANYELLAS', 'CAPELLADES', 'CAPOLAT',
        'CARDEDEU', 'CARDONA (BARCELONA)', 'CARME', 'CASSERRES', 'CASTELL DE L ARENY',
        'CASTELLAR DE N HUG', 'CASTELLAR DEL RIU', 'CASTELLAR DEL VALLÈS', 'CASTELLBELL I EL VILAR',
        'CASTELLBISBAL', 'CASTELLCIR', 'CASTELLDEFELS', 'CASTELLET I LA GORNAL', 'CASTELLFOLLIT DE RIUBREGÓS',
        'CASTELLFOLLIT DEL BOIX', 'CASTELLGALÍ', 'CASTELLNOU DE BAGES', 'CASTELLOLÍ', 'CASTELLTERÇOL',
        'CASTELLVÍ DE LA MARCA', 'CASTELLVÍ DE ROSANES', 'CENTELLES', 'CERCS',
        'CERDANYOLA DEL VALLÈS', 'CERVELLÓ', 'COLLBATÓ', 'COLLSUSPINA', 'COPONS',
        'CORBERA DE LLOBREGAT', 'CORNELLÀ DE LLOBREGAT', 'CUBELLES', 'DOSRIUS', 'EL BRUC',
        'EL BRULL', 'EL MASNOU', 'EL PAPIOL', 'EL PLA DEL PENEDÈS', 'EL PONT DE VILOMARA I ROCAFORT',
        'EL PRAT DE LLOBREGAT', 'ELS HOSTALETS DE PIEROLA', 'ELS PRATS DE REI', 'ESPARREGUERA',
        'ESPLUGUES DE LLOBREGAT', 'ESPUNYOLA', 'ESTANY', 'FIGARÓ-MONTMANY',
        'FÍGOLS', 'FOGARS DE LA SELVA', 'FOGARS DE MONTCLÚS', 'FOLGUEROLES',
        'FONOLLOSA', 'FONT-RUBÍ', 'GAIÀ', 'GALLIFA', 'GAVÀ', 'GELIDA',
        'GIRONELLA', 'GISCLARENY', 'GRANERA', 'GRANOLLERS', 'GUALBA',
        'GUARDIOLA DE BERGUEDÀ',
        'GURB', 'HOSPITALET DE LLOBREGAT', 'IGUALADA',
        'JORBA', 'L AMETLLA DEL VALLÈS', 'LA CANONJA',
        'LA GARRIGA', 'LA GRANADA (BARCELONA)', 'LA LLACUNA',
        'LA LLAGOSTA', 'LA NOU DE BERGUEDÀ', 'LA POBLA DE CLARAMUNT', 'LA POBLA DE LILLET',
        'LA QUAR', 'LA ROCA DEL VALLÈS', 'LA TORRE DE CLARAMUNT', 'LES CABANYES',
        'LES FRANQUESES DEL VALLÈS', 'LES MASIES DE RODA', 'LES MASIES DE VOLTREGÀ',
        'LLIÇÀ D AMUNT', 'LLIÇÀ DE VALL', 'LLINARS DEL VALLÈS', 'LLUÇÀ',
        'MALGRAT DE MAR', 'MALLA', 'MANLLEU', 'MANRESA', 'MARGANELL',
        'MARTORELL', 'MARTORELLES', 'MASQUEFA', 'MATADEPERA', 'MATARÓ',
        'MEDIONA', 'MOIÀ', 'MOLINS DE REI', 'MOLLET DEL VALLÈS', 'MONISTROL DE CALDERS',
        'MONISTROL DE MONTSERRAT', 'MONTCADA I REIXAC', 'MONTCLAR', 'MONTESQUIU',
        'MONTGAT', 'MONTMAJOR', 'MONTMANEU', 'MONTMELÓ', 'MONTORNÈS DEL VALLÈS',
        'MONTSENY', 'MUNTANYOLA', 'MURA', 'NAVARCLES', 'NAVÀS',
        'ÒDENA', 'OLÈRDOLA', 'OLESA DE BONESVALLS', 'OLESA DE MONTSERRAT',
        'OLIVELLA', 'OLOST', 'OLVAN', 'ORÍS', 'ORISTÀ',
        'ORPÍ', 'ÒRRIUS', 'PACS DEL PENEDÈS', 'PALAFOLLS',
        'PALAU-SOLITÀ I PLEGAMANS', 'PALLEJÀ', 'PALMA DE CERVELLÓ', 'PARETS DEL VALLÈS',
        'PERAFITA',
        'PIERA',
        'PINEDA DE MAR',
        'POLINYÀ',
        'PONTONS',
        'PRATS DE LLUÇANÈS',
        'PREMIÀ DE DALT',
        'PREMIÀ DE MAR',
        'PUIGDÀLBER',
        'PUIG-REIG',
        'PUJALT',
        'RAJADELL',
        'RELLINARS',
        'RIPOLLET',
        'RODA DE TER',
        'RUBÍ',
        'RUBIÓ',
        'RUPIT I PRUIT',
        'SABADELL',
        'SAGÀS',
        'SALDES',
        'SALLENT',
        'SANT ADRIÀ DE BESÒS',
        'SANT AGUSTÍ DE LLUÇANÈS',
        'SANT ANDREU DE LA BARCA',
        'SANT ANDREU DE LLAVANERES',
        'SANT ANTONI DE VILAMAJOR',
        'SANT BARTOMEU DEL GRAU',
        'SANT BOI DE LLOBREGAT',
        'SANT BOI DE LLUÇANÈS',
        'SANT CEBRIÀ DE VALLALTA',
        'SANT CELONI',
        'SANT CLIMENT DE LLOBREGAT',
        'SANT CUGAT DEL VALLÈS',
        'SANT CUGAT SESGARRIGUES',
        'SANT ESTEVE DE PALAUTORDERA',
        'SANT ESTEVE SESROVIRES',
        'SANT FELIU DE CODINES',
        'SANT FELIU DE LLOBREGAT',
        'SANT FELIU SASSERRA',
        'SANT FOST DE CAMPSENTELLES',
        'SANT FRUITÓS DE BAGES',
        'SANT HIPÒLIT DE VOLTREGÀ',
        'SANT ISCLE DE VALLALTA',
        'SANT JAUME DE FRONTANYÀ',
        'SANT JOAN DE VILATORRADA',
        'SANT JOAN DESPÍ',
        'SANT JULIÀ DE CERDANYOLA',
        'SANT JULIÀ DE VILATORTA',
        'SANT JUST DESVERN',
        'SANT LLORENÇ D HORTONS',
        'SANT LLORENÇ SAVALL',
        'SANT MARTÍ D ALBARS',
        'SANT MARTÍ DE CENTELLES',
        'SANT MARTÍ DE TOUS',
        'SANT MARTÍ SARROCA',
        'SANT MARTÍ SESGUEIOLES',
        'SANT MATEU DE BAGES',
        'SANT PERE DE RIBES',
        'SANT PERE DE RIUDEBITLLES',
        'SANT PERE DE TORELLÓ',
        'SANT PERE DE VILAMAJOR',
        'SANT PERE SALLAVINERA',
        'SANT POL DE MAR',
        'SANT QUINTÍ DE MEDIONA',
        'SANT QUIRZE DE BESORA',
        'SANT QUIRZE DEL VALLÈS',
        'SANT QUIRZE SAFAJA',
        'SANT SADURNÍ D ANOIA',
        'SANT SADURNÍ D OSORMORT',
        'SANT SALVADOR DE GUARDIOLA',
        'SANT VICENÇ DE CASTELLET',
        'SANT VICENÇ DE MONTALT',
        'SANT VICENÇ DE TORELLÓ',
        'SANT VICENÇ DELS HORTS',
        'SANTA CECÍLIA DE VOLTREGÀ',
        'SANTA COLOMA DE CERVELLÓ',
        'SANTA COLOMA DE GRAMENET',
        'SANTA EUGÈNIA DE BERGA',
        'SANTA EULÀLIA DE RIUPRIMER',
        'SANTA EULÀLIA DE RONÇANA',
        'SANTA FE DEL PENEDÈS',
        'SANTA MARGARIDA DE MONTBUI',
        'SANTA MARGARIDA I ELS MONJOS',
        'SANTA MARIA DE BESORA',
        'SANTA MARIA DE CORCÓ',
        'SANTA MARIA DE MARTORELLES',
        'SANTA MARIA DE MERLÈS',
        'SANTA MARIA DE MIRALLES',
        'SANTA MARIA DE PALAUTORDERA',
        'SANTA MARIA D OLÓ',
        'SANTA PERPÈTUA DE MOGODA',
        'SANTA SUSANNA', 'SANTPEDOR',
        'SENTMENAT','SEVA', 'SITGES',
        'SOBREMUNT', 'SORA', 'SUBIRATS',
        'SÚRIA', 'TAGAMANENT', 'TALAMANCA',
        'TARADELL', 'TAVÈRNOLES', 'TAVERTET',
        'TEIÀ', 'TERRASSA', 'TIANA',
        'TONA', 'TORDERA', 'TORELLÓ',
        'TORRELAVIT', 'TORRELLES DE FOIX',
        'TORRELLES DE LLOBREGAT',
        'ULLASTRELL',
        'VACARISSES',
        'VALLBONA D ANOIA',
        'VALLCEBRE',
        'VALLGORGUINA',
        'VALLIRANA',
        'VALLROMANES',
        'VECIANA',
        'VIC',
        'VILADA',
        'VILADECANS',
        'VILADECAVALLS',
        'VILAFRANCA DEL PENEDÈS',
        'VILALBA SASSERRA',
        'VILANOVA DE SAU',
        'VILANOVA DEL CAMÍ',
        'VILANOVA DEL VALLÈS',
        'VILANOVA I LA GELTRÚ',
        'VILASSAR DE DALT',
        'VILASSAR DE MAR',
        'VILOBÍ DEL PENEDÈS',
        'VIVER I SERRATEIX',
        'TARRAGONA',
        'LlEIDA',
        'GIRONA',
        'SILS',
        'SALT',
        'CACERES',
        'MINAYA'
      ];

  for (let i = 0; i <= (NomPoblacion.length)-1 ; i += 1) {
      selectPob.innerHTML += `<option value="${NomPoblacion[i]}">${NomPoblacion[i]}</option>`;

  }

//  FIN MUNICIPIOS de barcelona 



// DESAHUCIO

// -- SITUACION DEL DESAHUCIO -->

//<script type="text/javascript" >

$(document).ready(function() {    // cual es el desahucio ?

  $("#des").change(function(e) {
      /*  fecDes.disabled = false;
          desHora.disabled = false;
          desNot.disabled = false;
      */


    if ( ($("#des").val())=="PROGRAMADO" ||
         ($("#des").val())=="EJECUTADO" ||
         ($("#des").val())=="REPROGRAMADO" ||
         ($("#des").val())=="SUSPENDIDO"
         ) {

          $("#fecDes").prop("readonly",false);
          $("#desHora").prop("readonly",false);
          $("#desNot").prop("readonly",false);
          
          $("desDemanda").prop("readonly",false);
          $("desJuzgado").prop("readonly",false);
          $("desNumJuzgado").prop("readonly",false);
          $("desPobJuzgado").prop("readonly",false);
          
          fecDes.disabled = false;
          desHora.disabled = false;
          desNot.disabled = false;

          desDemanda.disabled = false;
          desJuzgado.disabled = false;
          desNumJuzgado.disabled= false;
          desPobJuzgado.disabled= false;

        } else {
       
          // Si todo está en orden entonces
          // la indocumentación estará vacia

          fecDes.disabled = true;
          desHora.disabled = true;
          desNot.disabled = true;

          desDemanda.disabled = true;
          desJuzgado.disabled = true;
          desNumJuzgado.disabled= true;
          desPobJuzgado.disabled= true;

        }
  })

})

// -- FIN situacion de la documentación -->















// -- SITUACION DE LA DOCUMENTACION -->

//<script type="text/javascript" >

  $(document).ready(function() {    // cual es la situación ?

    $("#extSit").change(function(e) {

      if ( ($("#extSit").val())=="ind" ||
           ($("#extSit").val())=="INDOCUMENTADO/A" ||
           ($("#extSit").val())=="ARRAIGO SOCIAL" ||
           ($("#extSit").val())=="ARRAIGO FAMILIAR" ||
           ($("#extSit").val())=="ARRAIGO LABORAL" ||
           ($("#extSit").val())=="VISADO ESTUDIANTE" 
           ) {

            // indSit.value = "";
            indSit.disabled = false;
            //document.getElementById('indSit').readOnly = false;

          } else {
         
            //("#indSit").hide();

            // Si todo está en orden entonces
            // la indocumentación estará vacia

            indSit.value = "";      
            indSit.disabled = true;

          }

    })

  })

// -- FIN situacion de la documentación -->
