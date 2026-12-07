<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

$this->includeComponentClass("poll_quest");
$cmp = new PollQuest($this);
$cmp->executeComponent();
