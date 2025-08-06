<?php
require_once 'db_config.php';
class CL_QUERIES
{
	private $conn;
	public function __construct()
	{
		$database = new Database();
		$db = $database->dbConnection();
		$this->conn = $db;
    }
	public function runQuery($sql)
	{
		$stmt = $this->conn->prepare($sql);
		return $stmt;
	}

	function get_categories()
	{
		try 
		{
			$stmt  = $this->conn->prepare("SELECT *FROM tbl_categories");
			$stmt->execute();
			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	        return ['error' => $error_message];
	    }
	}

	function get_organizations_by_owner($created_by)
	{
		try 
		{
			$stmt  = $this->conn->prepare("SELECT *FROM tbl_service_providers WHERE created_by = :created_by");
			$stmt->bindparam(":created_by",$created_by);
			$stmt->execute();
			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	        return ['error' => $error_message];
	    }
	}

	function register_user($username, $email, $password, $role)
	{
		try 
		{
			$sha_password = hash("sha512",$password);
			$h_password = password_hash($sha_password, PASSWORD_DEFAULT);
			$stmt  = $this->conn->prepare("INSERT INTO tbl_users (username, email, password, role) VALUES (:username, :email, :password, :role);");
			$stmt->bindparam(":username",$username);
			$stmt->bindparam(":email",$email);
			$stmt->bindparam(":password",$h_password);
			$stmt->bindparam(":role",$role);
			$stmt->execute();

			return true;
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	        return false;
	    }
	}

	function add_organization($name, $category_id, $description, $address, $city, $region, $country, $latlng, $phone, $email, $website, $whatsapp_number, $facebook_url, $instagram_url, $linkedin_url, $cover_image,$created_by)
	{
		try 
		{
			$stmt  = $this->conn->prepare("INSERT INTO tbl_service_providers (name, category_id, description, address, city, region, country, latlng, phone, email, website, whatsapp_number, facebook_url, instagram_url, linkedin_url, cover_image, created_by) VALUES (:name, :category_id, :description, :address, :city, :region, :country, :latlng, :phone, :email, :website, :whatsapp_number, :facebook_url, :instagram_url, :linkedin_url, :cover_image, :created_by);");
			$stmt->bindparam(":name",$name);
			$stmt->bindparam(":category_id",$category_id);
			$stmt->bindparam(":description",$description);
			$stmt->bindparam(":address",$address);
			$stmt->bindparam(":city",$city);
			$stmt->bindparam(":region",$region);
			$stmt->bindparam(":country",$country);
			$stmt->bindparam(":latlng",$latlng);
			$stmt->bindparam(":phone",$phone);
			$stmt->bindparam(":email",$email);
			$stmt->bindparam(":website",$website);
			$stmt->bindparam(":whatsapp_number",$whatsapp_number);
			$stmt->bindparam(":facebook_url",$facebook_url);
			$stmt->bindparam(":instagram_url",$instagram_url);
			$stmt->bindparam(":linkedin_url",$linkedin_url);
			$stmt->bindparam(":cover_image",$cover_image);
			$stmt->bindparam(":created_by",$created_by);
			$stmt->execute();

			return true;
		} 
		catch (PDOException $ex) 
	    {
	    	echo $ex->getMessage();
	    	error_log($ex->getMessage());
	        return false;
	    }
	}

	function get_service_providers_by_cat($category_id)
	{
		try 
		{
			$stmt  = $this->conn->prepare("SELECT *FROM tbl_service_providers WHERE category_id = :category_id");
			$stmt->bindparam(":category_id",$category_id);
			$stmt->execute();
			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	        return ['error' => $error_message];
	    }
	}

	function get_service_provider_by_id($id)
	{
		try 
		{
			$stmt  = $this->conn->prepare("SELECT *FROM tbl_service_providers WHERE id = :id");
			$stmt->bindparam(":id",$id);
			$stmt->execute();
			return $stmt->fetch(PDO::FETCH_ASSOC);
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	        return ['error' => $error_message];
	    }
	}

	function give_review($review_by,$g_rating,$comment,$service_id)
	{
		try 
		{
			$stmt  = $this->conn->prepare("INSERT INTO reviews (service_id, review_by, g_rating,comment) VALUES (:service_id, :review_by, :g_rating,:comment);");
			$stmt->bindparam(":service_id",$service_id);
			$stmt->bindparam(":review_by",$review_by);
			$stmt->bindparam(":g_rating",$g_rating);
			$stmt->bindparam(":comment",$comment);
			$stmt->execute();

			return true;
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	        return false;
	    }
	}
	function get_service_reviews($service_id)
	{
		try 
		{
			$stmt  = $this->conn->prepare("SELECT *FROM reviews,tbl_user WHERE review_by = user_id AND service_id = :service_id");
			$stmt->bindparam(":service_id",$service_id);
			$stmt->execute();
			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	        return ['error' => $error_message];
	    }
	}

	function search_providers($search_query)
	{
		try 
		{
			$stmt  = $this->conn->prepare("SELECT name,id,cover_image,city FROM tbl_service_providers WHERE name LIKE :search_query OR city LIKE :search_query LIMIT 10");
			$search_query = "%".$search_query."%";
			$stmt->bindparam(":search_query",$search_query);
			$stmt->execute();
			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	        return ['error' => $error_message];
	    }
	}

	function user_exists($email)
	{
	    try 
	    {
	        $stmt = $this->conn->prepare("SELECT id FROM tbl_user WHERE email = :email");
	        $stmt->bindParam(":email", $email);
	        $stmt->execute();
	        
	        $row = $stmt->fetch(PDO::FETCH_ASSOC);

	        if ($row)
	        {
	            return $row['id'];  // return user id if found
	        } 
	        else
	        {
	            return false; // user not found
	        }
	    } 
	    catch (PDOException $ex) 
	    {
	        error_log($ex->getMessage());
	        return false;
	    }
	}


	function register_vistor($email,$first_name,$last_name,$profile, &$user_id)
	{
		try 
		{
			$username = $first_name.rand(111,999);
			$stmt  = $this->conn->prepare("INSERT INTO tbl_user (username, first_name, last_name, email,  profile) VALUES (:username, :first_name, :last_name, :email,  :profile);");
			$stmt->bindparam(":username",$username);
			$stmt->bindparam(":email",$email);
			$stmt->bindparam(":first_name",$first_name);
			$stmt->bindparam(":last_name",$last_name);
			$stmt->bindparam(":profile",$profile);
			$stmt->execute();
			$user_id = $this->conn->lastInsertId();
			return true;
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	    	$user_id = null;
	        return false;
	    }
	}
	function get_user($email)
	{
		try 
		{
			$stmt  = $this->conn->prepare("SELECT *FROM tbl_user WHERE email = :email");
			$stmt->bindparam(":email",$email);
			$stmt->execute();
			return $stmt->fetch(PDO::FETCH_ASSOC);
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	        return ['error' => $error_message];
	    }
	}

	function get_rating_by_cat($rating_for)
	{
		try 
		{
			$stmt  = $this->conn->prepare("SELECT *FROM tbl_rating_criterias WHERE rating_for = :rating_for");
			$stmt->bindparam(":rating_for",$rating_for);
			$stmt->execute();
			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	        return ['error' => $error_message];
	    }
	}

	function rate($rating_cid,$rate,$provider,$rated_by)
	{
		try 
		{
			$stmt  = $this->conn->prepare("INSERT INTO tbl_rating (rating_cid, rate, provider, rated_by) VALUES (:rating_cid, :rate, :provider, :rated_by);");
			$stmt->bindparam(":rating_cid",$rating_cid);
			$stmt->bindparam(":rate",$rate);
			$stmt->bindparam(":provider",$provider);
			$stmt->bindparam(":rated_by",$rated_by);
			$stmt->execute();
			return true;
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	        return false;
	    }
	}

	function get_provider_rating($provider,$rating_cid)
	{
		try 
		{
			$stmt  = $this->conn->prepare("SELECT *FROM tbl_rating WHERE provider = :provider AND rating_cid = :rating_cid");
			$stmt->bindparam(":provider",$provider);
			$stmt->bindparam(":rating_cid",$rating_cid);
			$stmt->execute();
			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	        return ['error' => $error_message];
	    }
	}

	function get_destinations()
	{
		try 
		{
			$stmt  = $this->conn->prepare("SELECT city, COUNT(*) AS business_count FROM tbl_service_providers WHERE city IS NOT NULL AND city != ''GROUP BY city ORDER BY business_count DESC;");
			$stmt->execute();
			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	        return ['error' => $error_message];
	    }
	}

	function get_provider_by_city($city)
	{
		try 
		{
			$stmt  = $this->conn->prepare("SELECT *FROM tbl_service_providers WHERE city = :city AND category_id = 1");
			$stmt->bindparam(":city",$city);
			$stmt->execute();
			return $stmt->fetchAll(PDO::FETCH_ASSOC);
		} 
		catch (PDOException $ex) 
	    {
	    	error_log($ex->getMessage());
	        return ['error' => $error_message];
	    }
	}

	
}
?>
