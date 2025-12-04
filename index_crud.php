<?php  include('conexion.php'); ?>
<!DOCTYPE html>
<html>
<head>
	<title>Inicio - CRUD</title>
	<link rel="stylesheet" type="text/css" href="css/estilos.css">
    <style type="text/css">
        .paginacion{
            display: flex;
            justify-content: center;
            font-size: 25px;
        }
        .paginacion a{
            color: blue;
            padding: 5px;
        }
    </style>
</head>
<body>
    <h1 id="tituloindex">Bienvenido a mi Crud</h1>

    <div class="contenido">
    	<form action="" method="get">
    		<input type="text" name="buscar">
    		<button type="submit" name="enviar">Buscar</button>
    		<button><a href="index.php">Mostrar Todo</a></button>
    		<button id="btncrear"><a href="crear.php">Crear</a></button>
            <?php
               
               $porpagina = 3;//esta es la cantidad de registros que quiero que me muestre por pagina
                     if(isset($_GET['pagina'])){
                        if($_GET['pagina']==1){
                            header("Location:index.php");
                        }else{
                            $pagina=$_GET['pagina'];
                        }
                    }else{
                        $pagina = 1;//primera pagina(index.php)
                    }

                $siguiente = $pagina+1;
                $anterior = $pagina-1;

                $desde = ($pagina-1)*$porpagina;

                $sql = "SELECT * FROM usuarios";



                $resultado = mysqli_query($conexion,$sql);

                $registros = mysqli_num_rows($resultado);
                
                $total_paginas = ceil($registros/$porpagina);

                echo "Tienes un total de " . $registros . " Usuario(s)";
              ?>
              
    	</form>

    </div>

   
    
    <?php 
         
         
          
         $busqueda = mysqli_real_escape_string($conexion,$_GET['buscar']);

         $sql_limit = "SELECT * FROM usuarios WHERE nombre LIKE '%$busqueda%' OR apellido LIKE '%$busqueda%' OR cargo LIKE '%$busqueda%' LIMIT $desde,$porpagina";

         $resultado = mysqli_query($conexion,$sql_limit);

         $registros = mysqli_num_rows($resultado);

         if($registros>0){?>
    
    <div id="cajatabla">
    	<table>
    		<th style="background-color: #3380ff;color: white;padding: 5px; border: 1px solid #eee">Id</th>
    		<th style="background-color: #3380ff;color: white;padding: 5px;border: 1px solid #eee">Nombre</th>
    		<th style="background-color: #3380ff;color: white;padding: 5px;border: 1px solid #eee">Apellido</th>
    		<th style="background-color: #3380ff;color: white;padding: 5px;border: 1px solid #eee">Cargo</th>
            <th style="background-color: #3380ff;color: white;padding: 5px;border: 1px solid #eee">Foto</th>
            <th style="text-align: right;background-color: #3380ff;color: white">Acc</th>
            <th style="text-align: left;background-color: #3380ff;color: white">iones</th>
    		<tr>
    			<?php foreach($resultado as $datos):?>
    			<td><?php echo $datos['id']?></td>
    			<td><?php echo $datos['nombre']?></td>
    			<td><?php echo $datos['apellido']?></td>
    			<td><?php echo $datos['cargo']?></td>
                <td><img width=100 src="/crud/uploads/<?php echo $datos['imagen']?>"></td>
    			<td><button style="background-color: orange"><a href="actualizar.php?id=<?php echo $datos['id']?>">Actualizar</a></button></td>
   				<td><button style="background-color: #e51414"><a href="eliminar.php?id=<?php echo $datos['id']?>&imagen=<?php echo $datos['imagen']?>">Eliminar</a></button></td>
    		</tr>
    		<?php endforeach;?>
    	</table>
    </div>
    
    <div class="paginacion">

        <?php 
        if($registros>4){
            /*
               $siguiente = $pagina+1;
               $anterior = $pagina-1;//6
           */  
           $pasos = $siguiente+1;//3
           if($pagina==$total_paginas){
            $pasos = $anterior+1;//17
           }else{
            $pasos-=1;
           }  
         ?>
        
         <?php 
         //flecha anterior
              if(isset($_GET['pagina']) && $_GET['pagina']>1){
                echo "<a href='index.php'>Primera</a>";
                echo "<a href='?pagina=" . $anterior . "'>&laquo;</a>"; 
              }
              
           ?>  

        <?php 
          //paginacion
            for($i=$pagina;$i<=$pasos;$i++){
            echo "<a href='?pagina=" . $i . "'>" . $i . "</a> ";
           }
         ?>
          
          <?php 
          //flecha siguiente
              if(!isset($_GET['pagina']) || $_GET['pagina']<$total_paginas){
                echo "<a href='?pagina=" . $siguiente . "'>&raquo;</a>";
                echo "<a href='?pagina=" . $total_paginas . "'>Ultima</a>"; 
              }
              
           ?>
         
    </div>      
     <div style="display: flex;justify-content: center;">
         <?php 
           echo "Mostrando pagina " . $pagina . " de " . $total_paginas . "<br>";
          ?>
     </div>
     <div style="display: flex;justify-content: center;">
        <?php if(isset($_GET['error'])):?>
            <p><?php echo htmlentities($_GET['error']);?></p>
        <?php endif;?>
    </div>
    <div style="display: flex;justify-content: center;">
        <?php if(isset($_GET['error2'])):?>
            <p><?php echo htmlentities($_GET['error2']);?></p>
        <?php endif;?>
    </div>
     
        <?php }
        }else{
        echo "<h3 id='tituloindex'>No hay registros que mostrar</h3>";
    }
           ?>
</body>
</html>