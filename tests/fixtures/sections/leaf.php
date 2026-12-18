<?php

/** @var \BrightNucleus\View\View $this */
$context = $this->getContext();
echo $context['site'], ':', $context['title'], ':', implode(',', array_keys($context['options']));
