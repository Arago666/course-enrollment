## Start project

- **./run.sh**


## Бекенд (larevel)
- 1.Получить список курсов студента (GET /api/students/{id}/courses)
    - Example http://localhost:8000/api/students/1/courses
- 2.Купить или продлить доступ (POST /api/enroll)
  - На странице http://localhost:5173/student/3
- 3.Проверить доступ к одному курсу (GET /api/courses/{id}/access?student_id=XXX)
    - Example http://localhost:8000/api/courses/1/access?student_id=1
- 4.Написать сидер для добавления 2-3 тестовых студентов в базу +


## Frontend:
- Нужно сделать простую страницу (/student/{id})
  - Example  http://localhost:5173/student/3
