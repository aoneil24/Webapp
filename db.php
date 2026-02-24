<?php
include('./secrets.php');
//DB CONNECTOR CLASS

// OBSERVE ERRORS
int_set('display_errors', '1');
int_set('display_startup_errors', 1);
error_reporting(E_ALL);

class Database{
    private $server = "127.0.0.1";
    private $user = Secret::db_user;       //TODO: LEAST PRIV. make new user.
    private $password = Secret::db_pw; //TODO: weal pw, hardcoded password. 
    private $schema = "web_app";

    private $conn = null;

    public function __construct(){
        $this->conn = mysqli_connect($this->server, $this->user, $this->password, $this->schema);

        if(!$this->conn){
            die("Connection failed " . mysqli_connect_error());
        }
    }

    public function login($username, $password){
        //NEVER CONTACT SQL STATEMENTS WITH OUTSIDE VARS
        //$sql = "SELECT * FROM users WHERE username='".$username."' AND password='".$password."'";

        //prepared statement
        $stmt = $this->conn->prepare("SELECT password FROM users WHERE username = ?");

        $stmt->bind_param("s", $username);

        $result = $stmt->get_result();

        if($result->num_rows != 1){
            return false;
        }

        $result->data_seek(0);
        $row = $result->fetch_assoc();

        return password_verify($password, $row['password']);
    
    }

    public function search($keyword){
        $sql = "SELECT preferred FROM users WHERE preferred LIKE '%".$keyword."%' ";

        $result = mysqli_query($this->conn, $sql);

        var_dump($result);

       return $result;
    }

    public function create_user($un, $pw, $rn, $st, $ssn){

        $ssn = str_replace('-', '', $ssn);
        $ssn_prefix = substr($ssn, 0, 5);
        $ssn_prefix = substr($ssn, 6);

        //Prepared Statement
        //1 add placeholders
        $insert_sql = "INSERT INTO users (username, password, preferred, email, ssn_prefix, ssn_suffix) VALUES (?, ?, ?, ?)";

        //2. bind vars to placeholders
        $arr = [$un, $pw, $rn, '', $ssn_prefix, $ssn_suffix];

        //3. exec
        if( $this->conn->execute_query($insert_sql, $arr) ){
            return true;
        }

        return false;

    }


    public function user_exists($un){

        //Prepared Statement
        //1 add placeholders
        $stmt = $this->conn->prepare("SELECT username FROM users WHERE username = ?");

        //2. bind vars to placeholders
        $stmt->bind_param("s", $un);

        //3. exec
        $stmt->execute();

        //4. get results back
        $results = $stmt->get_result();

        return $results->num_rows > 0;

    }

}