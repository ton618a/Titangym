# Documentación de Arquitectura de Software - TitanGym

**Versión:** 1.0  
**Fecha:** 19 de Febrero de 2026  
**Proyecto:** Sistema de Gestión de Gimnasio (TitanGym)

---

## 1. Justificación de Servicios Backend

La arquitectura del sistema TitanGym se basa en un enfoque de **Arquitectura Orientada a Servicios (SOA)** o estilo de **Microservicios**, donde la lógica de negocio se divide en dominios funcionales independientes. Cada servicio opera de manera autónoma, exponiendo una API HTTP para su consumo.

### 1.1 Servicios Individuales

#### **A. auth-service (Servicio de Autenticación)**
*   **Responsabilidad:** Gestionar la identidad de los usuarios, el inicio de sesión (login), cierre de sesión (logout) y la validación de sesiones activas. Es la "fuente de la verdad" para la seguridad del sistema.
*   **Justificación:** Al separar la autenticación, centralizamos la lógica de seguridad. Si en el futuro se requiere cambiar el mecanismo de encriptación o la estrategia de tokens (ej. JWT a OAuth2), solo se modifica este servicio sin afectar a los demás.

#### **B. consulta-service (Servicio de Consultas)**
*   **Responsabilidad:** Proveer información del perfil del socio y datos relacionados con su estado en el gimnasio.
*   **Relación con otros servicios:** Consume al `auth-service` para validar que quien realiza la consulta tiene permisos legítimos antes de entregar datos sensibles.

#### **C. inscripcion-service (Servicio de Inscripciones)**
*   **Responsabilidad:** Manejar la lógica de reservas, horarios y registro de socios en clases o actividades.
*   **Justificación:** Este es el dominio con mayor volatilidad y reglas de negocio cambiantes (cupos, horarios). Aislarlo permite iterar rápidamente sin riesgo de romper la autenticación o la consulta de perfiles.

### 1.2 Patrón Arquitectónico Interno (Arquitectura en Capas)

Dentro de cada microservicio, se utiliza una **Arquitectura en Capas** estricta para garantizar la separación de responsabilidades (SoC).

*   **📂 Controller (Capa de Presentación):**
    *   **Función:** Recibe la petición HTTP (`Request`), valida la entrada básica y orquesta la llamada al servicio correspondiente. Finalmente, construye y envía la respuesta (`RespuestaJson`).
    *   **Relación:** Solo habla con la capa de `Service`. No accede a la base de datos directamente.
*   **📂 Service (Capa de Negocio):**
    *   **Función:** Contiene toda la lógica de negocio (reglas, validaciones de dominio, cálculos).
    *   **Relación:** Orquesta los datos obtenidos de los `Repository` y puede llamar a clientes de integración (`AuthClient`).
*   **📂 Repository (Capa de Acceso a Datos):**
    *   **Función:** Abstrae la comunicación con la base de datos. Contiene las consultas SQL y transforma los resultados en estructuras de datos utilizables.
    *   **Justificación:** Permite cambiar el motor de base de datos o la estructura de las tablas sin afectar la lógica de negocio.
*   **📂 Database:** Contiene la configuración de conexión (Singleton/Wrapper de PDO).
*   **📂 Domain:** Define excepciones de dominio y objetos de valor que cruzan las capas.
*   **📂 Http:** Abstracciones para manejar peticiones y respuestas de manera uniforme.
*   **📂 Integracion:** Clientes HTTP (ej. `AuthClient`) para comunicarse con otros microservicios internos.

### 1.3 Ventajas Técnicas
*   **Mantenibilidad:** Los cambios están localizados. Un error en el módulo de inscripciones no tumba el sistema de login.
*   **Escalabilidad:** Se podría desplegar cada servicio en servidores distintos si la carga lo requiere.
*   **Desacoplamiento:** Las capas internas reducen la dependencia entre el framework HTTP y la lógica de negocio.

---

## 2. Comunicación Frontend-Backend

La comunicación sigue el modelo **Cliente-Servidor** utilizando **REST** (Representational State Transfer) sobre HTTP.

### 2.1 Consumo de Endpoints
El Frontend (archivos `.js` en `public/scripts`) actúa como una *Single Page Application* (SPA) ligera o una aplicación web dinámica que consume APIs.

*   **Mecanismo:** Se utiliza la API nativa `fetch` de JavaScript.
*   **Formato de Intercambio:** JSON (`application/json`). Tanto las peticiones como las respuestas viajan en este formato ligero y estándar.

### 2.2 Flujo de una Petición (Request Lifecycle)
1.  **Browser:** El usuario hace clic en "Iniciar Sesión". El JS captura el evento, previene el envío tradicional del formulario y construye un objeto JSON con credenciales.
2.  **Red:** Se envía un `POST` a `/backend/auth-service/public/index.php/v1/login`.
3.  **Backend (Routing):** El `index.php` actúa como *Front Controller*, enrutando la petición al `ControladorLogin`.
4.  **Backend (Procesamiento):**
    *   `ControladorLogin` extrae datos.
    *   `ServicioAutenticacion` verifica lógica.
    *   `SocioRepository` consulta SQL a la BD.
5.  **Respuesta:** El backend retorna un JSON con un código HTTP (200 OK, 401 Unauthorized, etc.) y, en caso de éxito, un **Token de Acceso**.

### 2.3 Manejo de Sesiones y Autenticación
*   **Token-Based Auth:** El sistema no utiliza sesiones de servidor PHP tradicionales (`session_start`) para la API, sino tokens (probablemente JWT o tokens opacos) que el frontend almacena en `localStorage` (`tg_token`).
*   **Interacción entre Microservicios:**
    *   Cuando el frontend pide el perfil al `consulta-service`, envía el token en el header `Authorization: Bearer <token>`.
    *   El `consulta-service` no tiene acceso directo a la tabla de sesiones. Utiliza `AuthClient` para hacer una petición HTTP interna (vía cURL) al `auth-service` y preguntar: "¿Es este token válido?".
    *   Esto garantiza que solo el `auth-service` tenga la responsabilidad de validar credenciales.

---

## 3. Justificación Técnica de la Base de Datos

### 3.1 Conexión y `Conexion.php`
*   **PDO (PHP Data Objects):** Se utiliza la librería estándar PDO para la conexión.
*   **Clase `Conexion`:** Actúa como un *Wrapper* o envoltorio sobre PDO.
    *   **Seguridad:** Configura `PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION` para manejar errores como excepciones, evitando exponer detalles de la BD al usuario final.
    *   **Configuración:** Lee las credenciales inyectadas, promoviendo que no haya credenciales "hardcodeadas" en el código.

### 3.2 Patrón Repository
En lugar de escribir SQL dentro de los Controladores, se usa el patrón **Repository**.
*   `SocioRepository`, `InscripcionRepository`, etc., encapsulan las consultas `SELECT`, `INSERT`, `UPDATE`.
*   **Ventaja:** Si se cambia el nombre de una tabla, solo se actualiza el repositorio, no todo el sistema.

### 3.3 Seguridad en la Conexión
*   **Variables de Entorno (`.env`):** Las credenciales (host, usuario, contraseña) se cargan desde un archivo `.env` fuera del código fuente versionado. Esto es una práctica estándar de seguridad (The Twelve-Factor App).
*   **Prepared Statements:** El uso de PDO con sentencias preparadas mitiga casi totalmente el riesgo de **Inyección SQL**, separando la consulta SQL de los datos ingresados por el usuario.

---

## 4. Fundamentos Académicos

Esta arquitectura demuestra la aplicación práctica de principios de ingeniería de software avanzados:

### 4.1 Principios SOLID
*   **SRP (Single Responsibility Principle):** Cada clase tiene una única razón para cambiar. El `ControladorLogin` solo gestiona la petición HTTP de login; no valida contraseñas ni escribe en la BD.
*   **DIP (Dependency Inversion Principle):** Los controladores dependen de abstracciones (interfaces o clases de servicio inyectadas) y no de implementaciones concretas de bajo nivel (como la conexión a BD directa).

### 4.2 Arquitectura en Capas y MVC
Aunque es una API, sigue el principio de **Model-View-Controller (adaptado)**:
*   **Model:** `Repository` + `Domain` (Entidades de datos).
*   **View:** `RespuestaJson` (La "vista" es el JSON retornado).
*   **Controller:** `Controller` (Orquestador).

### 4.3 Separación de Responsabilidades (SoC)
Existe una frontera clara entre el **Frontend** (HTML/JS/CSS) y el **Backend** (PHP/SQL). Esto permite que equipos distintos trabajen en paralelo. El frontend ignora cómo se guardan los datos, y el backend ignora cómo se muestran.

---

## 5. Conclusión Técnica

La arquitectura propuesta para **TitanGym** representa una solución robusta, moderna y escalable. Al evitar una estructura monolítica acoplada y optar por una separación clara de servicios y capas, el sistema garantiza:

1.  **Alta Cohesión:** Cada módulo se enfoca en una tarea específica.
2.  **Bajo Acoplamiento:** Los cambios en un módulo tienen impacto mínimo en otros.
3.  **Seguridad por Diseño:** Mediante el uso de tokens, validación centralizada y sentencias preparadas.

Este diseño cumple con los estándares académicos y de la industria para el desarrollo de software web mantenible y profesional.