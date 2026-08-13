<?php

echo "Hola,PHP\n";


//variables primirivas

//string
$mi_primer_string = "hola que tal\n";
echo $mi_primer_string;




//integer
$miPrimerInteger = 12;
$segundoInteger = 4;
$total = $miPrimerInteger + $segundoInteger;

echo "este es el resultado de la suma : $total \n";

//Double

$miPrimerDouble = 4.5;
$segundoDouble = 1.8;
$total2 = $miPrimerDouble + $segundoDouble;
echo "este es el resultado de la suma : $total2 \n";

// boolean y los comparativos 
$miPrimerBolean = true;
if ($miPrimerBolean == false) {
    echo "no es falso porque es verdadero\n";
}else{
    echo "entro al else porque es verdadero\n";
}

$mensaje2 = ($miPrimerBolean == true) ?"si es verdadero":"no es falso\n";
echo $mensaje2 ."\n";

// ternario

$edad = 17;

$mensaje = ($edad >= 18)?"es mayor de edad, tienes: $edad":"eres menor de edad, tienes:  $edad";
echo $mensaje."\n";

// constantes

const Mi_Primera_Constante = "Hola soy tu primera constante en php \n";
echo Mi_Primera_Constante;

// lista 

$miprimeralista = ['hola','que','hace',];

//Formas de recorrer una Array

//foreach

foreach($miprimeralista as $lista ){
    echo "$lista"." ";
}

//para clave valor

$persona = [
    "nombre" => "Leonardo",
    "edad" => 26,
    "rol" => "Developer"
];

foreach ($persona as $clave => $valor) {
    echo "$clave: $valor\n";
}

// con bucles for

$lenguajes = ['PHP','PYTHON','JAVASCRIPT','REACT'];


for($i = 0; $i < count($lenguajes); $i++){
    echo $lenguajes[$i]." ";
}

echo "\n";
/* precarga la array con la bariable creada llamada conteo, para que no haga la funcion count cada ves que se ubgrese al for.*/
$lenguajes2 = ['PHP2','PYTHON2','JAVASCRIPT2','REACT2'];
$conteo2 = count($lenguajes);

for($i = 0; $i < $conteo2; $i++){
    echo $lenguajes2[$i]." ";
}
 echo "\n";

//array walk / array_map

//array_walk
$num = [1,2,3,4];

/* array_walk($num , function($valor,$clave){
 echo "el numero es $valor \n";
}); */

array_walk($num, fn($valor,$clave) => print("el numero es $valor \n"));

echo "\n";
//array_map

$num2 = [2,4,5,6];
$aumento =1;
$lasuma = array_map(fn($valor) => $valor + $aumento, $num2);

array_walk($lasuma, function($result){
    echo "este es el resultado : ".$result."\n ";
});


$resultado_num2 = array_map(fn($n)=> $n, $num2);echo implode(", \n", $resultado_num2);

echo "\n";
// try catch

$dividir = fn($n1,$n2) => $n2 === 0 ? throw new Exception("no se puede dividir por cero ") : $n1/$n2;

try{
    echo $dividir(10,0);
}catch(Exception $e){
    echo "error, ".$e->getMessage();
}

echo "\n";
// clases "OBJETOS"

class Users {
    public $name;
    public $lastName;
    public $email;

    public $pasword;

    public function __construct($name,$lastName ,$email, $pasword) {
        $this->name = $name;
        $this->lastName = $lastName;
        $this->email = $email;
        $this->pasword = $pasword;
    }

}

$listUsers = [];

$users1 = new Users("leo","miranda","leonardo19926@outlook.es","pass1");
$users2 = new Users("lucho","tobar","lucho@outlook.es","pass12");
$users3 = new Users("matias","baeza","matias@outlook.es","pass123");
$users4 = new Users("gamaliel","moya","gamaliel@outlook.es","pass1234");
$users5 = new Users("erika","aristizabal","erika@outlook.es","pass1235");


array_push($listUsers, $users1, $users2, $users3, $users4, $users5);

array_walk($listUsers, function($user) {
    echo "nombre: ".$user->name." apellido: ".$user->lastName." correo:  ".$user->email." contraseña ".$user->pasword."\n";
 });

