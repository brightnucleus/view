<?php

/** @var \BrightNucleus\View\View $this */
echo $this->getContext()['title'], '(', $this->section('leaf'), ')';
