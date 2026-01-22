## Instalacija
- Potrebno je imati instaliranu MongoDB bazu podataka
- Instalarati module sa npm install 
- Pokrenuti aplikaciju sa npm start
- U pregledniku otvoriti http://127.0.0.1:3000

## Upotreba
- Aplikacija pri pokretanju otvara stranicu dobrodošlice
- Napravljena je schema za novi objekt zvan `projects`
- Pristupa im se sa rutom http://127.0.0.1:3000/projects
- Novi projekt se dodaje sa http://127.0.0.1:3000/projects/new 
- Nakon unosa vodi vas na index stranicu gdje imate `Show`, `Edit` ili `Delete`
- Na stranici detalja projekta možete dodavati članove tima

## Atributi projekta
- Naziv projekta (name)
- Opis projekta (description)
- Cijena projekta (price)
- Obavljeni poslovi (completedTasks)
- Datum početka (startDate)
- Datum završetka (endDate)
- Članovi tima (teamMembers) - dodaju se preko forme na stranici detalja projekta
