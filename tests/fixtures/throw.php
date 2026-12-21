<?php

ob_start();
echo 'discard me';
throw new RuntimeException('template failed', 42);
