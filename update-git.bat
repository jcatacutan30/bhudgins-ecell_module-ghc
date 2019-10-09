@echo off
set commitMessage="Development Mode: %date% %time%"
git add *
git commit -m %commitMessage%
git push
echo %commitMessage%
