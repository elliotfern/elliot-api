# Backend API con Clean Architecture

Este proyecto es un backend API desarrollado con Symfony que sigue los principios de **Clean Architecture** para mantener un código modular, mantenible y testeable.

---

## Estructura del proyecto

El código está organizado en capas, separando las responsabilidades según los principios de Clean Architecture:

src/
├── Application
├── Domain
├── Infrastructure
└── Interface

### Detalle de cada directorio

#### 1. Domain — Reglas de negocio

Contiene las **entidades del dominio** y los **objetos de valor**, que representan la lógica central de negocio.

-   `Entity/`: Clases que representan objetos del dominio (ejemplo: `User`).
-   `ValueObject/`: Objetos inmutables con lógica (ejemplo: `Email`, `UserId`).
-   `Repository/`: Interfaces para acceder a datos, que la capa Infrastructure debe implementar.
-   `Service/`: Servicios del dominio (si aplica).

#### 2. Application — Reglas de aplicación

Define la lógica de casos de uso que implementan las funcionalidades del sistema.

-   `UseCase/`: Casos de uso como crear usuario, actualizar usuario, login, etc.
-   `Dto/`: Objetos de transferencia de datos usados para comunicar las capas.
-   `Service/`: Interfaces para servicios técnicos necesarios en los casos de uso (ejemplo: hashing, JWT).

#### 3. Interface — Adaptadores de interfaz

Controladores HTTP que exponen la API REST.

-   `Http\Controller/`: Clases que reciben peticiones, validan, llaman a los casos de uso y devuelven respuestas JSON.

#### 4. Infrastructure — Frameworks y drivers

Implementación concreta de servicios técnicos, persistencia, listeners, etc.

-   `Persistence/`: Implementación del repositorio usando Doctrine, con las entidades de base de datos.
-   `Service/`: Implementaciones técnicas (ejemplo: JWT, hashing).
-   `Http\EventListener/`: Listeners para Symfony (manejo de excepciones, seguridad).
-   `Helper/`: Utilidades y helpers técnicos.

---

## Flujo de una petición API

1. El cliente hace una petición HTTP.
2. Symfony enruta la petición a un controlador en `Interface\Http\Controller`.
3. El controlador deserializa la petición a un DTO y la valida.
4. Llama al caso de uso correspondiente en `Application\UseCase`.
5. El caso de uso aplica la lógica de negocio usando entidades y servicios del dominio.
6. Cuando necesita datos, usa las interfaces de repositorio definidas en `Domain\Repository`.
7. La implementación concreta en `Infrastructure\Persistence` usa Doctrine para acceder a la base de datos.
8. El resultado se devuelve al controlador, que responde con JSON al cliente.

---

## Principios clave aplicados

-   **Independencia del framework:** La lógica de negocio no depende de Symfony ni Doctrine.
-   **Separación clara de responsabilidades:** Cada capa tiene una función única y bien definida.
-   **Inversión de dependencias:** La capa de dominio y aplicación no conocen detalles de infraestructura.
-   **Testabilidad:** Puedes probar la lógica central sin frameworks ni bases de datos.

---

## Cómo contribuir

-   Coloca la lógica de negocio pura en `Domain`.
-   Los casos de uso y validaciones en `Application`.
-   Los controladores solo deben manejar la interacción HTTP.
-   Las implementaciones concretas de acceso a datos o servicios externos van en `Infrastructure`.

---

## Contacto

Para dudas o sugerencias, contacta a [tu-email@ejemplo.com].

---

_Este README fue generado para ayudarte a entender y mantener la arquitectura limpia de este proyecto Symfony._
