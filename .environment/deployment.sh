#!/bin/bash

### DIRECTORIES ###
CCDIR=$(realpath $(dirname ${BASH_SOURCE[0]}))
PROJECTDIR=$(realpath ${CCDIR}/../)
TEMPDIR=$(realpath ${PROJECTDIR}/console/runtime)
HOMEDIR=`eval echo "~"`

### EXECUTABLES ###
PHP=`which php`
COMPOSER=`which composer`

$PHP ${PROJECTDIR}/yii migrate --interactive=0
$PHP ${PROJECTDIR}/yii rbac/migrate --interactive=0