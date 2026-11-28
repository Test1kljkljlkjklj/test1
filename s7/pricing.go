package s7

func RefundS7(days int, channel string) bool {
	return days > 30 && channel == "web"
}
