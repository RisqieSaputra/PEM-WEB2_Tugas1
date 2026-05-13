# Personal Home Page

A responsive personal website built with Bootstrap 5 and Bootswatch theme, featuring CRUD functionality for educational records.

## Features

### Grid System (12-grid Bootstrap)
- **header.php**: Bootstrap carousel component
- **menu.php**: Bootstrap navbar with navigation links
- **sidebar.php**: Bootstrap list group (3 columns)
- **main.php**: Dynamic content area (9 columns)
- **footer.php**: Bootstrap alerts component

### Pages
1. **Home Page**: Profile display using Bootstrap Card Horizontal component
2. **About Me Page**: Hobbies, favorite menu, and organizational experience using Bootstrap Accordion
3. **Contact Me Page**: Social media links using Bootstrap Card Groups with icons
4. **My Studies**: Educational records with CRUD functionality

### Database Tables
- **users**: User authentication (id, username, password, role)
- **level**: Education levels (id, nama) - e.g., TK, SD, SMP, SMA, Universitas
- **studies**: Study records (id, nama, idlevel, keterangan, tahun_lulus, foto_sekolah)

### Authentication
- Login/Logout functionality
- CRUD operations require authentication
- User role display after login

## Installation

1. **Copy the files** to your XAMPP htdocs directory:
   ```
   C:\xampp\htdocs\PEMWEB-2\personal-homepage\
   ```

2. **Run the database setup script**:
   Open your browser and navigate to:
   ```
   http://localhost/PEMWEB-2/personal-homepage/setup_database.php
   ```
   
   This will:
   - Create the database `pemweb_personal`
   - Create all required tables
   - Insert default user and sample data

3. **Access the website**:
   ```
   http://localhost/PEMWEB-2/personal-homepage/
   ```

## Default Login Credentials

- **Username**: admin
- **Password**: admin123

## File Structure

```
personal-homepage/
├── index.php              # Main entry point
├── header.php             # Carousel component
├── menu.php               # Navbar with navigation
├── sidebar.php            # List group sidebar
├── main.php               # Dynamic content router
├── footer.php             # Alerts footer
├── home.php               # Profile page
├── about.php              # About me page
├── contact.php            # Contact page
├── view_studies.php       # Display studies
├── login.php              # Login form
├── logout.php             # Logout handler
├── level_crud.php         # CRUD for level table
├── studies_crud.php       # CRUD for studies table
├── database.php           # Database connection
├── setup_database.php     # Database setup script
├── uploads/               # Directory for uploaded images
└── README.md              # This file
```

## Technologies Used

- **PHP**: Server-side scripting
- **MySQL**: Database
- **Bootstrap 5**: CSS framework
- **Bootswatch**: Bootstrap theme (Cosmo)
- **Bootstrap Icons**: Icon library

## Usage

1. **View Profile**: Navigate to Home page
2. **About Me**: Click "About Me" in the menu
3. **Contact**: Click "Contact Me" for social media links
4. **View Studies**: Click "My Studies" > "View Studies"
5. **Manage Levels**: Login first, then click "My Studies" > "Manage Level"
6. **Manage Studies**: Login first, then click "My Studies" > "Manage Studies"

## CRUD Operations

### Level CRUD
- **Create**: Add new education levels (TK, SD, etc.)
- **Read**: View all levels in a table
- **Update**: Edit existing level names
- **Delete**: Remove levels (with confirmation)

### Studies CRUD
- **Create**: Add new study records with school photo upload
- **Read**: View all studies in a table
- **Update**: Edit existing study records
- **Delete**: Remove studies (with confirmation)

## Notes

- The `uploads/` directory is automatically created when uploading images
- All CRUD operations require user authentication
- The website uses a 12-grid Bootstrap system as specified
- Responsive design works on mobile, tablet, and desktop
