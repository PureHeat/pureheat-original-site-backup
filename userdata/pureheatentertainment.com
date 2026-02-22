--- 
customlog: 
  - 
    format: combined
    target: /etc/apache2/logs/domlogs/pureheatentertainment.com
  - 
    format: "\"%{%s}t %I .\\n%{%s}t %O .\""
    target: /etc/apache2/logs/domlogs/pureheatentertainment.com-bytes_log
documentroot: /home/nr4apna7mqed/public_html
group: nr4apna7mqed
hascgi: 0
homedir: /home/nr4apna7mqed
ip: 72.167.66.213
owner: gdresell
phpopenbasedirprotect: 1
port: 80
scriptalias: 
  - 
    path: /home/nr4apna7mqed/public_html/cgi-bin
    url: /cgi-bin/
serveradmin: webmaster@pureheatentertainment.com
serveralias: mail.pureheatentertainment.com www.pureheatentertainment.com
servername: pureheatentertainment.com
usecanonicalname: 'Off'
user: nr4apna7mqed
