<?php

  if (env('APP_ENV') == 'local') {
    return [
      'web' => 'http://localhost:8000',
      'servicio' => 'http://localhost:8000/r/ser/',
      'inscripcion' => 'http://localhost:8000/r/ins',
      'suscripcion' => 'http://localhost:8000/r/sus/',
      'pago' => 'http://localhost:8000/p/',
    ];
  } else {
    return [
      'web' => 'https://rezerva.es',
      'servicio' => 'https://rezerva.es/r/ser/',
      'inscripcion' => 'https://rezerva.es/r/ins',
      'suscripcion' => 'https://rezerva.es/r/sus/',
      'pago' => 'https://rezerva.es/p/',
    ];
  }
