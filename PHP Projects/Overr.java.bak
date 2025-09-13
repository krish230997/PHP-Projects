class Parent
{
	String name;
	int id;
	
	public Parent(String name,int id)
	{
		this.name=name;
		this.id=id;
	}
	
	public void dis()
	{
		System.out.println("Name is "+name);
		System.out.println("ID is "+id);
	}
} 

class Child extends Parent
{
	String address;
	
	public Child(String name,int id,String address)
	{
		super(name,id);
		this.address=address;
	}
	
	public void dis()
	{
		super.dis();
		System.out.println("Address is "+address);
	}
}

class Overr
{
	public static void main(String args[])
	{
		Child obj=new Child("XYZ",101,"Andheri");
		obj.dis();
	}
}