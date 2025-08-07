{ pkgs }: {
  deps = [
    pkgs.php
    pkgs.phpPackages.redis
    pkgs.phpPackages.pgsql
  ];
}