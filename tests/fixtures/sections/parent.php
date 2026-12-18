<?php

/** @var \BrightNucleus\View\View $this */
echo $this->getContext()['title'], '[';
echo $this->section('child', ['title' => 'inner', 'options' => ['b' => 2]]);
echo ']', $this->getContext()['title'];
