namespace Sleigh;

public class Sleigh : Dictionary<Child, string>;
public record Gift(string Name);
public record ManufacturedGift(string BarCode);
public record Child(string Name);

public record LoadResult(Sleigh? Sleigh, string? Error)
{
    public bool IsSuccess => Error is null;
}