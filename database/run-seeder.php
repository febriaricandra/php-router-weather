#!/usr/bin/env php
<?php

/**
 * Run Database Seeder
 * This script executes the database seeder to populate the database with initial data
 * 
 * Usage: php run-seeder.php
 */

// Change to the project root directory
chdir(__DIR__ . '/..');

// Run the seeder
require_once __DIR__ . '/seeders/DatabaseSeeder.php';
