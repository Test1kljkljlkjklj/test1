package s7

func RefundS7(days int, channel string, currency string) bool {
	return days > 30 && channel == "web" && currency == "EUR"
}
