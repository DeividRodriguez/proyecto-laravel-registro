<!DOCTYPE html>
<html>
<head>
    <title>Registro de Personas</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(to right, #0f2027, #203a43, #2c5364);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 400px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
        }

        h2 {
            text-align: center;
            color: #2c5364;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            padding: 10px;
            background-color: #2c5364;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background-color: #203a43;
        }

        .success {
            background: #d4edda;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .error {
            background: #f8d7da;
            padding: 10px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        ul {
            margin-top: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Registro de Personas</h2>

    <?php if(session('success')): ?>
        <div class="success">
            <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="error">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div><?php echo e($error); ?></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="/">
        <?php echo csrf_field(); ?>
        <input type="text" name="nombre" placeholder="Nombre completo">
        <input type="text" name="cedula" placeholder="Cédula">
        <button type="submit">Registrar</button>
    </form>

    <ul>
        <?php $__currentLoopData = $personas; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $persona): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><?php echo e($persona->nombre); ?> - <?php echo e($persona->cedula); ?></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>

</body>
</html><?php /**PATH C:\Users\deivi\Desktop\servidor-laravel\resources\views/personas/index.blade.php ENDPATH**/ ?>